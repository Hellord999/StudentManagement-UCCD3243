<?php

namespace App\Http\Controllers;

use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClubController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       $sort = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');
        $filters = $request->only(['search', 'role', 'date_from', 'date_to']); // Grab the filters

        $direction = in_array(strtolower($direction), ['asc', 'desc']) ? $direction : 'desc';
        $allowedSorts = ['club_name', 'role', 'join_date', 'created_at'];
        $sort = in_array($sort, $allowedSorts) ? $sort : 'created_at';

        // Determine base query (Admin vs Student)
        $query = Auth::user()->is_admin ? \App\Models\Club::with('user') : Auth::user()->clubs();

        // Calculate Statistics (before filtering so totals remain accurate)
        $stats = [
            'total'      => (clone $query)->count(),
            'this_year'  => (clone $query)->whereYear('join_date', date('Y'))->count(),
            'leadership' => (clone $query)->whereIn('role', ['President', 'Vice President', 'Secretary', 'Treasurer'])->count(),
            'members'    => (clone $query)->whereNotIn('role', ['President', 'Vice President', 'Secretary', 'Treasurer'])->count(),
        ];

        // Apply Filters
        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('club_name', 'like', '%' . $filters['search'] . '%');
            });
        }
        if (!empty($filters['role']) && $filters['role'] !== 'all') {
            $query->where('role', $filters['role']);
        }
        if (!empty($filters['date_from'])) {
            $query->where('join_date', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->where('join_date', '<=', $filters['date_to']);
        }

        // Execute Query with Pagination and Sorting
        $clubs = $query->orderBy($sort, $direction)->paginate(10)->appends($request->all());

        // Get unique roles for the dropdown filter in ascending order
        $roles = \App\Models\Club::select('role')->distinct()->orderBy('role', 'asc')->pluck('role');

        return view('clubs.index', compact('clubs', 'sort', 'direction', 'filters', 'stats', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clubs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'club_name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'description' => 'nullable|string',
            'join_date' => 'required|date',
        ]);

        Auth::user()->clubs()->create($validated);

        return redirect()->route('clubs.index')->with('success', 'Club record created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Club $club)
    {
        // Security: Ensure the logged-in user owns this specific record
        if ($club->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403);
        }

        // Return the show view and pass the club data to it
        return view('clubs.show', compact('club'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Club $club)
    {
        // Security: Ensure the user owns this record
        if ($club->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403);
        }
        return view('clubs.edit', compact('club'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Club $club)
    {
        if ($club->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403);
        }

        $validated = $request->validate([
            'club_name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'description' => 'nullable|string',
            'join_date' => 'required|date',
        ]);

        $club->update($validated);

        return redirect()->route('clubs.index')->with('success', 'Club record updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Club $club)
    {
        if ($club->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403);
        }

        $club->delete();

        return redirect()->route('clubs.index')->with('success', 'Club record deleted successfully!');
    }
}
