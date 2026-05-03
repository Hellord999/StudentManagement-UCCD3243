<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    private const MAX_ATTACHMENT_SIZE = 10240;
    private const MAX_POSTER_SIZE = 5120;

    /* ─────────────────────────────────────────────
     *  INDEX
     * ───────────────────────────────────────────── */
    public function index(Request $request)
    {
        $statsQuery = Event::query();
        if (!Auth::user()->isAdmin()) {
            $statsQuery->where('user_id', Auth::id());
        }

        $stats = [
            'total' => $statsQuery->count(),
            'this_month' => (clone $statsQuery)->whereMonth('event_date', now()->month)->count(),
            'upcoming' => (clone $statsQuery)->where('event_date', '>=', today())->count(),
            'last_30_days' => (clone $statsQuery)->where('event_date', '>=', now()->subDays(30))->count(),
        ];

        $query = Event::query();

        if (!Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        $query->search($request->input('search'));
        $query->ofType($request->input('type'));
        $query->ofRole($request->input('role'));

        if ($request->filled('date_from')) {
            $query->whereDate('event_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('event_date', '<=', $request->date_to);
        }

        $sortField = $request->input('sort', 'event_date');
        $sortDir = $request->input('direction', 'desc');
        $allowedSorts = ['event_name', 'event_date', 'event_type', 'organizer', 'participation_role', 'created_at'];

        if (!in_array($sortField, $allowedSorts)) {
            $sortField = 'event_date';
        }
        $sortDir = $sortDir === 'asc' ? 'asc' : 'desc';

        $query->orderBy($sortField, $sortDir);

        $events = $query->with('user')->paginate(10)->withQueryString();

        return view('events.index', [
            'events' => $events,
            'stats' => $stats,
            'eventTypes' => Event::eventTypes(),
            'roles' => Event::participationRoles(),
            'filters' => $request->only(['search', 'type', 'role', 'date_from', 'date_to', 'sort', 'direction']),
            'sort' => $sortField,
            'direction' => $sortDir,
        ]);
    }

    /* ─────────────────────────────────────────────
     *  CREATE
     * ───────────────────────────────────────────── */
    public function create()
    {
        return view('events.create', [
            'eventTypes' => Event::eventTypes(),
            'roles' => Event::participationRoles(),
        ]);
    }

    /* ─────────────────────────────────────────────
     *  STORE
     * ───────────────────────────────────────────── */
    public function store(Request $request)
    {
        $validated = $this->validateEvent($request);
        $validated['user_id'] = Auth::id();

        $fileData = [];
        $fileData = array_merge($fileData, $this->handleAttachment($request));
        $fileData = array_merge($fileData, $this->handlePoster($request));

        try {
            DB::transaction(function () use ($validated, $fileData) {
                Event::create(array_merge($validated, $fileData));
            });
        } catch (\Throwable $e) {
            if (!empty($fileData['attachment_path'])) {
                Storage::disk('public')->delete($fileData['attachment_path']);
            }
            if (!empty($fileData['poster_path'])) {
                Storage::disk('public')->delete($fileData['poster_path']);
            }
            throw $e;
        }

        return redirect()->route('events.index')
            ->with('success', 'Event "' . $validated['event_name'] . '" has been added successfully!');
    }

    /* ─────────────────────────────────────────────
     *  SHOW
     * ───────────────────────────────────────────── */
    public function show(Event $event)
    {
        Gate::authorize('view', $event);
        return view('events.show', compact('event'));
    }

    /* ─────────────────────────────────────────────
     *  EDIT
     * ───────────────────────────────────────────── */
    public function edit(Event $event)
    {
        Gate::authorize('update', $event);
        return view('events.edit', [
            'event' => $event,
            'eventTypes' => Event::eventTypes(),
            'roles' => Event::participationRoles(),
        ]);
    }

    /* ─────────────────────────────────────────────
     *  UPDATE
     * ───────────────────────────────────────────── */
    public function update(Request $request, Event $event)
    {
        Gate::authorize('update', $event);

        $validated = $this->validateEvent($request);

        $fileData = [];
        $fileData = array_merge($fileData, $this->handleAttachment($request, $event));
        $fileData = array_merge($fileData, $this->handlePoster($request, $event));

        try {
            DB::transaction(function () use ($event, $validated, $fileData) {
                $event->update(array_merge($validated, $fileData));
            });
        } catch (\Throwable $e) {
            if (!empty($fileData['attachment_path'])) {
                Storage::disk('public')->delete($fileData['attachment_path']);
            }
            if (!empty($fileData['poster_path'])) {
                Storage::disk('public')->delete($fileData['poster_path']);
            }
            throw $e;
        }

        return redirect()->route('events.show', $event)
            ->with('success', 'Event updated successfully!');
    }

    /* ─────────────────────────────────────────────
     *  DESTROY
     * ───────────────────────────────────────────── */
    public function destroy(Event $event)
    {
        Gate::authorize('delete', $event);

        $this->safeDeleteFile($event->attachment_path);
        $this->safeDeleteFile($event->poster_path);

        $eventName = $event->event_name;
        $event->delete();

        return redirect()->route('events.index')
            ->with('success', "Event \"{$eventName}\" has been deleted.");
    }

    /* ─────────────────────────────────────────────
     *  Private helpers
     * ───────────────────────────────────────────── */
    private function handleAttachment(Request $request, ?Event $event = null): array
    {
        if ($request->hasFile('attachment')) {
            $this->safeDeleteFile($event?->attachment_path);

            $file = $request->file('attachment');
            $extension = $file->getClientOriginalExtension();
            $safeName = Str::uuid() . '.' . $extension;

            return [
                'attachment_path' => $file->storeAs('events/attachments', $safeName, 'public'),
                'attachment_name' => $file->getClientOriginalName(), 
            ];
        }

        if ($request->boolean('remove_attachment') && $event?->attachment_path) {
            $this->safeDeleteFile($event->attachment_path);

            return [
                'attachment_path' => null,
                'attachment_name' => null,
            ];
        }

        return [];
    }

    private function handlePoster(Request $request, ?Event $event = null): array
    {
        if ($request->hasFile('poster')) {
            $this->safeDeleteFile($event?->poster_path);

            $poster = $request->file('poster');
            $extension = $poster->getClientOriginalExtension();
            $safeName = Str::uuid() . '.' . $extension;

            return [
                'poster_path' => $poster->storeAs('events/posters', $safeName, 'public'),
                'poster_name' => $poster->getClientOriginalName(),
            ];
        }

        if ($request->boolean('remove_poster') && $event?->poster_path) {
            $this->safeDeleteFile($event->poster_path);

            return [
                'poster_path' => null,
                'poster_name' => null,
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
            Log::warning('Failed to delete file from storage.', [
                'path' => $path,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'event_name' => 'required|string|max:255',
            'event_type' => ['required', Rule::in(Event::eventTypes())],
            'event_date' => 'required|date',
            'event_end_date' => [
                'nullable',
                'date',
                Rule::when(
                    $request->filled('event_date'),
                    ['after_or_equal:event_date']
                ),
                'before_or_equal:2099-12-31',
            ],
            'organizer' => 'required|string|max:255',
            'venue' => 'required|string|max:255',
            'participation_role' => ['required', Rule::in(Event::participationRoles())],
            'description' => 'nullable|string|max:2000',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:' . self::MAX_ATTACHMENT_SIZE,
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:' . self::MAX_POSTER_SIZE,
        ], [
            'event_name.required' => 'Event name is required.',
            'event_type.required' => 'Please select an event type.',
            'event_date.required' => 'Event date is required.',
            'event_end_date.after_or_equal' => 'End date must be on or after the start date.',
            'event_end_date.before_or_equal' => 'End date must be on or before 31 Dec 2099.',
            'organizer.required' => 'Organizer name is required.',
            'venue.required' => 'Venue is required.',
            'participation_role.required' => 'Please select your participation role.',
            'attachment.mimes' => 'Attachment must be a PDF, DOC, or DOCX file.',
            'attachment.max' => 'Attachment must not exceed 10MB.',
            'poster.image' => 'Poster must be an image file.',
            'poster.mimes' => 'Poster must be JPG, JPEG, PNG, or WEBP.',
            'poster.max' => 'Poster image must not exceed 5MB.',
        ]);
    }
}