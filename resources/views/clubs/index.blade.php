@extends('layouts.app')

@section('title', 'My Clubs')

@section('content')

<div class="page-header">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-people-fill me-2" style="color:var(--accent)"></i>My Clubs & Societies</h1>
            <p class="subtitle">Track your memberships and leadership roles</p>
        </div>
        <a href="{{ route('clubs.create') }}" class="btn-accent">
            <i class="bi bi-plus-lg me-1"></i> Add New Club
        </a>
    </div>
</div>

<div class="container pb-5">
    <div class="d-flex align-items-center justify-content-between mb-3 mt-5">
        <p class="mb-0" style="font-size:0.85rem;color:var(--muted)">
            <i class="bi bi-list-ul me-1"></i>
            Showing <strong>{{ $clubs->firstItem() ?? 0 }}–{{ $clubs->lastItem() ?? 0 }}</strong>
            of <strong>{{ $clubs->total() }}</strong> club(s)
        </p>
    </div>

    <div class="row g-3 mt-5">
        <div class="col-md-3">
            <div class="card-custom p-3 text-center">
                <h6 style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em;">Total Clubs</h6>
                <h3 style="color: var(--primary); margin-top: 0.5rem;">{{ $stats['total'] }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-custom p-3 text-center">
                <h6 style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em;">Joined This Year</h6>
                <h3 style="color: var(--accent); margin-top: 0.5rem;">{{ $stats['this_year'] }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-custom p-3 text-center">
                <h6 style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em;">Leadership Roles</h6>
                <h3 style="color: var(--success); margin-top: 0.5rem;">{{ $stats['leadership'] }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-custom p-3 text-center">
                <h6 style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em;">Member Roles</h6>
                <h3 style="color: #8b5cf6; margin-top: 0.5rem;">{{ $stats['members'] }}</h3>
            </div>
        </div>
    </div>

    <div class="card-custom p-3 mb-4 mt-5">
        <form method="GET" action="{{ route('clubs.index') }}" id="filterForm">
            <input type="hidden" name="sort" value="{{ $sort }}">
            <input type="hidden" name="direction" value="{{ $direction }}">

            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label">Search</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-radius:8px 0 0 8px;border:1.5px solid var(--border)">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0"
                               style="border-radius:0 8px 8px 0"
                               placeholder="Club Name / Society Name"
                               value="{{ $filters['search'] ?? '' }}">
                    </div>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="all">All Roles</option>
                        @foreach($roles as $role)
                            <option value="{{ $role }}" @selected(($filters['role'] ?? 'all') === $role)>
                                {{ $role }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">Date From</label>
                    <input type="date" name="date_from" class="form-control" value="{{ $filters['date_from'] ?? '' }}">
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">Date To</label>
                    <input type="date" name="date_to" class="form-control" value="{{ $filters['date_to'] ?? '' }}">
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn-primary-custom w-100">
                        <i class="bi bi-funnel me-1"></i> Apply
                    </button>
                    <a href="{{ route('clubs.index') }}" class="btn-outline-custom w-100 text-center" style="text-decoration:none; padding:8px;">
                        Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    @if($clubs->isEmpty())
        <div class="card-custom p-5 text-center">
            <i class="bi bi-diagram-3" style="font-size:3rem;color:var(--muted)"></i>
            <h5 class="mt-3" style="color:var(--muted)">No clubs found</h5>
            <p style="color:var(--muted);font-size:0.88rem">Add a new club membership to get started.</p>
            <a href="{{ route('clubs.create') }}" class="btn-accent mt-2 d-inline-block">
                <i class="bi bi-plus-lg me-1"></i> Add First Club
            </a>
        </div>
    @else
        <div class="card-custom overflow-hidden">
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:0.875rem">
                    <thead style="background:var(--surface);border-bottom:2px solid var(--border)">
                        <tr>
                            <th style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                @include('clubs.sort_link', ['label'=>'Club Name', 'field'=>'club_name'])
                            </th>

                            @if(Auth::user()->is_admin)
                            <th style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                Student
                            </th>
                            @endif

                            <th style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                @include('clubs.sort_link', ['label'=>'Role', 'field'=>'role'])
                            </th>
                            <th style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                @include('clubs.sort_link', ['label'=>'Date Joined', 'field'=>'join_date'])
                            </th>
                            <th style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600;text-align:right">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clubs as $club)
                        <tr class="event-row" onclick="window.location='{{ route('clubs.show', $club) }}'"
                            style="border-bottom:1px solid var(--border); cursor:pointer;">

                            <td style="padding:13px 16px;font-weight:600;color:var(--primary)">
                                {{ $club->club_name }}
                            </td>

                            @if(Auth::user()->is_admin)
                            <td style="padding:13px 16px;color:var(--muted)">
                                <i class="bi bi-person me-1" style="font-size:0.75rem"></i>
                                {{ $club->user->name }}
                            </td>
                            @endif

                            <td style="padding:13px 16px">
                                <span class="badge-role">{{ $club->role }}</span>
                            </td>

                            <td style="padding:13px 16px;white-space:nowrap;color:var(--muted)">
                                <i class="bi bi-calendar3 me-1" style="font-size:0.75rem"></i>
                                {{ \Carbon\Carbon::parse($club->join_date)->format('d M Y') }}
                            </td>

                            <td style="padding:13px 16px;text-align:right" onclick="event.stopPropagation()">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('clubs.show', $club) }}"
                                       class="btn btn-sm"
                                       style="background:#f0f5ff;color:var(--primary);border-radius:6px;padding:4px 10px"
                                       title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('clubs.edit', $club) }}"
                                       class="btn btn-sm"
                                       style="background:#fff7e6;color:#7a4a00;border-radius:6px;padding:4px 10px"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('clubs.destroy', $club) }}"
                                          onsubmit="return confirm('Delete \'{{ addslashes($club->club_name) }}\'? This cannot be undone.')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm"
                                                style="background:#fdeaea;color:var(--danger);border-radius:6px;padding:4px 10px"
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if($clubs->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $clubs->links('events.pagination') }} 
            </div>
        @endif
    @endif
</div>
@endsection
