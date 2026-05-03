@extends('layouts.app')

@section('title', 'My Achievements')

@section('content')

<div class="page-header">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-trophy-fill me-2" style="color:var(--accent)"></i>My Achievements</h1>
            <p class="subtitle">Track your awards, certificates, recognitions, and competition results</p>
        </div>
        <a href="{{ route('achievements.create') }}" class="btn-accent">
            <i class="bi bi-plus-lg me-1"></i> Add Achievement
        </a>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-3 mt-5">
        <div class="col-md-3">
            <div class="card-custom p-3 text-center">
                <h6 style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em;">Total Achievements</h6>
                <h3 style="color: var(--primary); margin-top: 0.5rem;">{{ $stats['total'] }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-custom p-3 text-center">
                <h6 style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em;">This Year</h6>
                <h3 style="color: var(--accent); margin-top: 0.5rem;">{{ $stats['this_year'] }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-custom p-3 text-center">
                <h6 style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em;">Certificates</h6>
                <h3 style="color: var(--success); margin-top: 0.5rem;">{{ $stats['certificates'] }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-custom p-3 text-center">
                <h6 style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em;">Awards</h6>
                <h3 style="color: #d94040; margin-top: 0.5rem;">{{ $stats['awards'] }}</h3>
            </div>
        </div>
    </div>

    <div class="card-custom p-3 mb-4 mt-5">
        <form method="GET" action="{{ route('achievements.index') }}">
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
                               placeholder="Title, issuer, notes..."
                               value="{{ $filters['search'] ?? '' }}">
                    </div>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        <option value="all">All Types</option>
                        @foreach($achievementTypes as $type)
                            <option value="{{ $type }}" @selected(($filters['type'] ?? 'all') === $type)>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">Date From</label>
                    <input type="date" name="date_from" class="form-control"
                           value="{{ $filters['date_from'] ?? '' }}">
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">Date To</label>
                    <input type="date" name="date_to" class="form-control"
                           value="{{ $filters['date_to'] ?? '' }}">
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-funnel me-1"></i> Apply
                    </button>
                    <a href="{{ route('achievements.index') }}" class="btn-outline-custom">
                        Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <p class="mb-0" style="font-size:0.85rem;color:var(--muted)">
            <i class="bi bi-list-ul me-1"></i>
            Showing <strong>{{ $achievements->firstItem() ?? 0 }}-{{ $achievements->lastItem() ?? 0 }}</strong>
            of <strong>{{ $achievements->total() }}</strong> achievement(s)
        </p>
        <span style="font-size:0.78rem;color:var(--muted)">10 per page</span>
    </div>

    @if($achievements->isEmpty())
        <div class="card-custom p-5 text-center">
            <i class="bi bi-trophy" style="font-size:3rem;color:var(--muted)"></i>
            <h5 class="mt-3" style="color:var(--muted)">No achievements found</h5>
            <p style="color:var(--muted);font-size:0.88rem">Try adjusting your filters or add your first achievement.</p>
            <a href="{{ route('achievements.create') }}" class="btn-accent mt-2 d-inline-block">
                <i class="bi bi-plus-lg me-1"></i> Add First Achievement
            </a>
        </div>
    @else
        <div class="card-custom overflow-hidden">
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:0.875rem">
                    <thead style="background:var(--surface);border-bottom:2px solid var(--border)">
                        <tr>
                            <th style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                @include('achievements.sort_link', ['label'=>'Title','field'=>'achievement_title'])
                            </th>
                            <th style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                @include('achievements.sort_link', ['label'=>'Type','field'=>'achievement_type'])
                            </th>
                            <th style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                @include('achievements.sort_link', ['label'=>'Date','field'=>'date_received'])
                            </th>
                            <th style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                @include('achievements.sort_link', ['label'=>'Issuer','field'=>'issuer'])
                            </th>
                            @if(Auth::user()->isAdmin())
                            <th style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">
                                Created By
                            </th>
                            @endif
                            <th style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600">Proof</th>
                            <th style="padding:12px 16px;font-size:0.76rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted);font-weight:600;text-align:right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($achievements as $achievement)
                        <tr class="event-row" onclick="window.location='{{ route('achievements.show', $achievement) }}'"
                            style="border-bottom:1px solid var(--border)">
                            <td style="padding:13px 16px;font-weight:600;color:var(--primary)">
                                {{ $achievement->achievement_title }}
                            </td>
                            <td style="padding:13px 16px">
                                <span class="badge-type">{{ $achievement->achievement_type }}</span>
                            </td>
                            <td style="padding:13px 16px;white-space:nowrap;color:var(--muted)">
                                <i class="bi bi-calendar3 me-1" style="font-size:0.75rem"></i>
                                {{ $achievement->date_received->format('d M Y') }}
                            </td>
                            <td style="padding:13px 16px">{{ $achievement->issuer }}</td>
                            @if(Auth::user()->isAdmin())
                            <td style="padding:13px 16px;color:var(--muted)">
                                <i class="bi bi-person me-1" style="font-size:0.75rem"></i>
                                {{ $achievement->user->name }}
                            </td>
                            @endif
                            <td style="padding:13px 16px">
                                @if($achievement->certificate_path)
                                    <span title="{{ $achievement->certificate_name }}"
                                          style="font-size:0.72rem;background:#fff7e6;color:#7a4a00;border-radius:5px;padding:2px 7px">
                                        <i class="bi bi-paperclip"></i> File
                                    </span>
                                @else
                                    <span style="font-size:0.72rem;color:var(--muted)">-</span>
                                @endif
                            </td>
                            <td style="padding:13px 16px;text-align:right" onclick="event.stopPropagation()">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('achievements.show', $achievement) }}"
                                       class="btn btn-sm"
                                       style="background:#f0f5ff;color:var(--primary);border-radius:6px;padding:4px 10px"
                                       title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('achievements.edit', $achievement) }}"
                                       class="btn btn-sm"
                                       style="background:#fff7e6;color:#7a4a00;border-radius:6px;padding:4px 10px"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('achievements.destroy', $achievement) }}"
                                          onsubmit="return confirm('Delete \'{{ addslashes($achievement->achievement_title) }}\'? This cannot be undone.')">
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

        @if($achievements->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $achievements->links('events.pagination') }}
            </div>
        @endif
    @endif
</div>
@endsection
