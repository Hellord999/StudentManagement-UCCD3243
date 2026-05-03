<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AchievementController extends Controller
{
    private const MAX_CERTIFICATE_SIZE = 10240;

    public function index(Request $request)
    {
        $statsQuery = Achievement::query();
        if (!Auth::user()->isAdmin()) {
            $statsQuery->where('user_id', Auth::id());
        }

        $stats = [
            'total' => $statsQuery->count(),
            'this_year' => (clone $statsQuery)->whereYear('date_received', now()->year)->count(),
            'certificates' => (clone $statsQuery)->where('achievement_type', 'Certificate')->count(),
            'awards' => (clone $statsQuery)->where('achievement_type', 'Award')->count(),
        ];

        $query = Achievement::query();
        if (!Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        $query->search($request->input('search'));
        $query->ofType($request->input('type'));

        if ($request->filled('date_from')) {
            $query->whereDate('date_received', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date_received', '<=', $request->date_to);
        }

        $sortField = $request->input('sort', 'date_received');
        $sortDir = $request->input('direction', 'desc');
        $allowedSorts = ['achievement_title', 'achievement_type', 'issuer', 'date_received', 'created_at'];

        if (!in_array($sortField, $allowedSorts)) {
            $sortField = 'date_received';
        }
        $sortDir = $sortDir === 'asc' ? 'asc' : 'desc';

        $achievements = $query->with('user')->orderBy($sortField, $sortDir)->paginate(10)->withQueryString();

        return view('achievements.index', [
            'achievements' => $achievements,
            'stats' => $stats,
            'achievementTypes' => Achievement::achievementTypes(),
            'filters' => $request->only(['search', 'type', 'date_from', 'date_to', 'sort', 'direction']),
            'sort' => $sortField,
            'direction' => $sortDir,
        ]);
    }

    public function create()
    {
        return view('achievements.create', [
            'achievementTypes' => Achievement::achievementTypes(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateAchievement($request);
        $validated['user_id'] = Auth::id();

        $fileData = $this->handleCertificate($request);

        try {
            DB::transaction(function () use ($validated, $fileData) {
                Achievement::create(array_merge($validated, $fileData));
            });
        } catch (\Throwable $e) {
            if (!empty($fileData['certificate_path'])) {
                Storage::disk('public')->delete($fileData['certificate_path']);
            }
            throw $e;
        }

        return redirect()->route('achievements.index')
            ->with('success', 'Achievement "' . $validated['achievement_title'] . '" has been added successfully!');
    }

    public function show(Achievement $achievement)
    {
        Gate::authorize('view', $achievement);

        return view('achievements.show', compact('achievement'));
    }

    public function edit(Achievement $achievement)
    {
        Gate::authorize('update', $achievement);

        return view('achievements.edit', [
            'achievement' => $achievement,
            'achievementTypes' => Achievement::achievementTypes(),
        ]);
    }

    public function update(Request $request, Achievement $achievement)
    {
        Gate::authorize('update', $achievement);

        $validated = $this->validateAchievement($request);
        $fileData = $this->handleCertificate($request, $achievement);
        $oldCertificatePath = $fileData['_old_certificate_path'] ?? null;
        unset($fileData['_old_certificate_path']);

        try {
            DB::transaction(function () use ($achievement, $validated, $fileData) {
                $achievement->update(array_merge($validated, $fileData));
            });
        } catch (\Throwable $e) {
            if (!empty($fileData['certificate_path'])) {
                Storage::disk('public')->delete($fileData['certificate_path']);
            }
            throw $e;
        }

        $this->safeDeleteFile($oldCertificatePath);

        return redirect()->route('achievements.show', $achievement)
            ->with('success', 'Achievement updated successfully!');
    }

    public function destroy(Achievement $achievement)
    {
        Gate::authorize('delete', $achievement);

        $this->safeDeleteFile($achievement->certificate_path);

        $achievementTitle = $achievement->achievement_title;
        $achievement->delete();

        return redirect()->route('achievements.index')
            ->with('success', "Achievement \"{$achievementTitle}\" has been deleted.");
    }

    private function handleCertificate(Request $request, ?Achievement $achievement = null): array
    {
        if ($request->hasFile('certificate')) {
            $file = $request->file('certificate');
            $extension = $file->getClientOriginalExtension();
            $safeName = Str::uuid() . '.' . $extension;

            return [
                'certificate_path' => $file->storeAs('achievements/certificates', $safeName, 'public'),
                'certificate_name' => $file->getClientOriginalName(),
                '_old_certificate_path' => $achievement?->certificate_path,
            ];
        }

        if ($request->boolean('remove_certificate') && $achievement?->certificate_path) {
            return [
                'certificate_path' => null,
                'certificate_name' => null,
                '_old_certificate_path' => $achievement->certificate_path,
            ];
        }

        return [];
    }

    private function safeDeleteFile(?string $path): void
    {
        if (!$path) {
            return;
        }

        try {
            Storage::disk('public')->delete($path);
        } catch (\Exception $e) {
            Log::warning('Failed to delete achievement file from storage.', [
                'path' => $path,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function validateAchievement(Request $request): array
    {
        return $request->validate([
            'achievement_title' => 'required|string|max:255',
            'achievement_type' => ['required', Rule::in(Achievement::achievementTypes())],
            'issuer' => 'required|string|max:255',
            'date_received' => 'required|date|before_or_equal:today',
            'description' => 'nullable|string|max:2000',
            'certificate' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:' . self::MAX_CERTIFICATE_SIZE,
        ], [
            'achievement_title.required' => 'Achievement title is required.',
            'achievement_type.required' => 'Please select an achievement type.',
            'issuer.required' => 'Issuer is required.',
            'date_received.required' => 'Date received is required.',
            'date_received.before_or_equal' => 'Date received cannot be in the future.',
            'certificate.mimes' => 'Certificate must be a PDF, DOC, DOCX, JPG, JPEG, or PNG file.',
            'certificate.max' => 'Certificate must not exceed 10MB.',
        ]);
    }
}
