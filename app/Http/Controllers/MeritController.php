<?php

namespace App\Http\Controllers;

use App\Models\Merit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MeritController extends Controller
{
    use AuthorizesRequests;

    private const MAX_PROOF_SIZE = 10240; // 10MB

    /**
     * Display a listing of merit records.
     */
    public function index(Request $request)
{
    $query = Merit::query();

    // Security: Restrict non-admins
    if (!Auth::user()->isAdmin()) {
        $query->where('user_id', Auth::id());
    }

    // --- NEW FILTER LOGIC ---
    if ($request->filled('search')) {
        $query->where(function($q) use ($request) {
            $q->where('activity_name', 'like', '%' . $request->search . '%')
              ->orWhere('organizer', 'like', '%' . $request->search . '%');
        });
    }

    if ($request->filled('category') && $request->category !== 'all') {
        $query->where('category', $request->category);
    }
    // -------------------------

    $stats = [
        'total_points' => (clone $query)->sum('merit_points'),
        'total_hours'  => (clone $query)->sum('hours'),
        'count'        => (clone $query)->count(),
    ];

    $merits = $query->latest('start_date')->paginate(10)->withQueryString();

    return view('merits.index', compact('merits', 'stats'));
}

    /**
     * Show the form for creating a new merit record.
     */
    public function create()
    {
        return view('merits.create');
    }

    /**
     * Store a newly created merit record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'activity_name' => 'required|string|max:255',
            'category'      => ['required', Rule::in(Merit::meritCategories())],
            'hours'         => 'required|numeric|min:0',
            'merit_points'  => 'required|integer|min:0',
            'start_date'    => 'required|date',
            'end_date'      => 'nullable|date|after_or_equal:start_date',
            'organizer'     => 'required|string|max:255',
            'description'   => 'nullable|string',
            'proof'         => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:' . self::MAX_PROOF_SIZE,
        ]);

        if ($request->hasFile('proof')) {
            $path = $request->file('proof')->store('merit_proofs', 'public');
            $validated['proof_path'] = $path;
            $validated['proof_name'] = $request->file('proof')->getClientOriginalName();
        }

        $validated['user_id'] = Auth::id();

        Merit::create($validated);

        return redirect()->route('merits.index')
            ->with('success', 'Merit record successfully logged.');
    }

    /**
     * Display the specified merit record.
     */
    public function show(Merit $merit)
    {
        $this->authorize('view', $merit);
        return view('merits.show', compact('merit'));
    }

    /**
     * Show the form for editing the specified merit record.
     */
    public function edit(Merit $merit)
    {
        $this->authorize('update', $merit);
        return view('merits.edit', compact('merit'));
    }

    /**
     * Update the specified merit record.
     */
    public function update(Request $request, Merit $merit)
    {
        $this->authorize('update', $merit);

        $validated = $request->validate([
            'activity_name' => 'required|string|max:255',
            'category'      => ['required', Rule::in(Merit::meritCategories())],
            'hours'         => 'required|numeric|min:0',
            'merit_points'  => 'required|integer|min:0',
            'start_date'    => 'required|date',
            'end_date'      => 'nullable|date|after_or_equal:start_date',
            'organizer'     => 'required|string|max:255',
            'description'   => 'nullable|string',
            'proof'         => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:' . self::MAX_PROOF_SIZE,
        ]);

        if ($request->hasFile('proof')) {
            if ($merit->proof_path) {
                Storage::disk('public')->delete($merit->proof_path);
            }
            $validated['proof_path'] = $request->file('proof')->store('merit_proofs', 'public');
            $validated['proof_name'] = $request->file('proof')->getClientOriginalName();
        }

        $merit->update($validated);

        return redirect()->route('merits.index')
            ->with('success', 'Record updated successfully.');
    }

    /**
     * Remove the specified merit record.
     */
    public function destroy(Merit $merit)
    {
        $this->authorize('delete', $merit);

        if ($merit->proof_path) {
            Storage::disk('public')->delete($merit->proof_path);
        }

        $merit->delete();

        return redirect()->route('merits.index')
            ->with('success', 'Record deleted successfully.');
    }
}