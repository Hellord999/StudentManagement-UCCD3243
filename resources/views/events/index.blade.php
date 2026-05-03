@extends('layouts.app')

@section('title', 'My Events')

@section('content')

    <div class="page-header">
        <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h1><i class="bi bi-calendar3 me-2" style="color:var(--accent)"></i>My Events</h1>
                <p class="subtitle">Track all your co-curricular events, competitions and programmes</p>
            </div>
            <a href="{{ route('events.create') }}" class="btn-accent">
                <i class="bi bi-plus-lg me-1"></i> Add New Event
            </a>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row g-3 mt-5">
            <div class="col-md-3">
                <div class="card-custom p-3 text-center">
                    <h6 style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em;">
                        Total Events</h6>
                    <h3 style="color: var(--primary); margin-top: 0.5rem;">{{ $stats['total'] }}</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-custom p-3 text-center">
                    <h6 style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em;">
                        This Month</h6>
                    <h3 style="color: var(--accent); margin-top: 0.5rem;">{{ $stats['this_month'] }}</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-custom p-3 text-center">
                    <h6 style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em;">
                        Upcoming</h6>
                    <h3 style="color: var(--success); margin-top: 0.5rem;">{{ $stats['upcoming'] }}</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-custom p-3 text-center">
                    <h6 style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em;">
                        Last 30 Days</h6>
                    <h3 style="color: #8b5cf6; margin-top: 0.5rem;">{{ $stats['last_30_days'] }}</h3>
                </div>
            </div>
        </div>

        <div class="card-custom p-3 mb-4 mt-5">
            <form method="GET" action="{{ route('events.index') }}" id="filterForm">
                <input type="hidden" name="sort" value="{{ $sort }}">
                <input type="hidden" name="direction" value="{{ $direction }}">

                <div class="row g-2 align-items-end">

                    <div class="col-12 col-md-4">
                        <label class="form-label">Search</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"
                                style="border-radius:8px 0 0 8px;border:1.5px solid var(--border)">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-start-0"
                                style="border-radius:0 8px 8px 0" placeholder="Event name, organizer, venue…"
                                value="{{ $filters['search'] ?? '' }}">
                        </div>
                    </div>

                    <div class="col-6 col-md-2">
                        <label class="form-label">Event Type</label>
                        <select name="type" class="form-select">
                            <option value="all">All Types</option>
                            @foreach($eventTypes as $type)
                                <option value="{{ $type }}" @selected(($filters['type'] ?? 'all') === $type)>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-6 col-md-2">
                        <label class="form-label">My Role</label>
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

                    <div class="col-12 col-md-12 d-flex gap-2 mt-1">
                        <button type="submit" class="btn-primary-custom">
                            <i class="bi bi-funnel me-1"></i> Apply Filters
                        </button>
                        <a href="{{ route('events.index') }}" class="btn-outline-custom">
                            <i class="bi bi-x-circle me-1"></i> Clear
                        </a>
                    </div>

                </div>
            </form>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-3">
            <p class="mb-0" style="font-size:0.85rem;color:var(--muted)">
                <i class="bi bi-list-ul me-1"></i>
                Showing <strong>{{ $events->firstItem() ?? 0 }}–{{ $events->lastItem() ?? 0 }}</strong>
                of <strong>{{ $events->total() }}</strong> event(s)
            </p>

            <span style="font-size:0.78rem;color:var(--muted)">10 per page</span>
        </div>

        @if($events->isEmpty())
            <div class="card-custom p-5 text-center">
                <i class="bi bi-calendar-x" style="font-size:3rem;color:var(--muted)"></i>
                <h5 class="mt-3" style="color:var(--muted)">No events found</h5>
                <p style="color:var(--muted);font-size:0.88rem">Try adjusting your filters or add a new event.</p>
                <a href="{{ route('events.create') }}" class="btn-accent mt-2 d-inline-block">
                    <i class="bi bi-plus-lg me-1"></i> Add First Event
                </a>
            </div>
        @else
            <div class="card-custom overflow-hidden">
                <div class="table-responsive">
                    <table class="table mb-0" style="font-size:0.875rem">
                        <thead style="background:var(--surface);border-bottom:2px solid var(--border)">
                            <tr>
                                <th
                                    style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                    @include('events.sort_link', ['label' => 'Event Name', 'field' => 'event_name'])
                                </th>
                                <th
                                    style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                    @include('events.sort_link', ['label' => 'Type', 'field' => 'event_type'])
                                </th>
                                <th
                                    style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                    @include('events.sort_link', ['label' => 'Date', 'field' => 'event_date'])
                                </th>
                                <th
                                    style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                    @include('events.sort_link', ['label' => 'Organizer', 'field' => 'organizer'])
                                </th>
                                @if(Auth::user()->isAdmin())
                                    <th
                                        style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                        Created By
                                    </th>
                                @endif
                                <th
                                    style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                    @include('events.sort_link', ['label' => 'Role', 'field' => 'participation_role'])
                                </th>
                                <th
                                    style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                    Files</th>
                                <th
                                    style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600;text-align:right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($events as $event)
                                <tr class="event-row" onclick="window.location='{{ route('events.show', $event) }}'"
                                    style="border-bottom:1px solid var(--border)">

                                    <td style="padding:13px 16px;font-weight:600;color:var(--primary)">
                                        {{ $event->event_name }}
                                        @if($event->poster_path)
                                            <i class="bi bi-image ms-1" style="color:var(--accent);font-size:0.75rem"
                                                title="Has poster"></i>
                                        @endif
                                    </td>

                                    <td style="padding:13px 16px">
                                        <span class="badge-type">{{ $event->event_type }}</span>
                                    </td>

                                    <td style="padding:13px 16px;white-space:nowrap;color:var(--muted)">
                                        <i class="bi bi-calendar3 me-1" style="font-size:0.75rem"></i>
                                        {{ $event->event_date->format('d M Y') }}
                                        @if($event->event_end_date && $event->event_end_date != $event->event_date)
                                            <br>
                                            <span style="font-size:0.75rem">→ {{ $event->event_end_date->format('d M Y') }}</span>
                                        @endif
                                    </td>

                                    <td style="padding:13px 16px">{{ $event->organizer }}</td>

                                    @if(Auth::user()->isAdmin())
                                        <td style="padding:13px 16px;color:var(--muted)">
                                            <i class="bi bi-person me-1" style="font-size:0.75rem"></i>
                                            {{ $event->user->name }}
                                        </td>
                                    @endif

                                    <td style="padding:13px 16px">
                                        <span class="badge-role">{{ $event->participation_role }}</span>
                                    </td>

                                    <td style="padding:13px 16px">
                                        <div class="d-flex gap-1 flex-wrap">
                                            @if($event->attachment_path)
                                                <span title="{{ $event->attachment_name }}"
                                                    style="font-size:0.72rem;background:#eef;color:#334;border-radius:5px;padding:2px 7px">
                                                    <i class="bi bi-paperclip"></i> Doc
                                                </span>
                                            @endif
                                            @if($event->poster_path)
                                                <span title="{{ $event->poster_name }}"
                                                    style="font-size:0.72rem;background:#fff7e6;color:#7a4a00;border-radius:5px;padding:2px 7px">
                                                    <i class="bi bi-image"></i> Poster
                                                </span>
                                            @endif
                                            @if(!$event->attachment_path && !$event->poster_path)
                                                <span style="font-size:0.72rem;color:var(--muted)">—</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td style="padding:13px 16px;text-align:right" onclick="event.stopPropagation()">
                                        <div class="d-flex justify-content-end gap-1">
                                            <a href="{{ route('events.show', $event) }}" class="btn btn-sm"
                                                style="background:#f0f5ff;color:var(--primary);border-radius:6px;padding:4px 10px"
                                                title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('events.edit', $event) }}" class="btn btn-sm"
                                                style="background:#fff7e6;color:#7a4a00;border-radius:6px;padding:4px 10px"
                                                title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" action="{{ route('events.destroy', $event) }}"
                                                onsubmit="return confirm('Delete \'{{ addslashes($event->event_name) }}\'? This cannot be undone.')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm"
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

            @if($events->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $events->links('events.pagination') }}
                </div>
            @endif
        @endif

    </div>
@endsection