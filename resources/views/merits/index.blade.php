@extends('layouts.app')

@section('title', 'Merit Tracker')

@section('content')

<div class="page-header">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-award me-2" style="color:var(--accent)"></i>Merit Tracker</h1>
            <p class="subtitle">Log your contribution hours and track your merit points progress</p>
        </div>
        <a href="{{ route('merits.create') }}" class="btn-accent">
            <i class="bi bi-plus-lg me-1"></i> Add Merit Record
        </a>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-3 mt-5">
        <div class="col-md-4">
            <div class="card-custom p-3 text-center">
                <h6 style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em;">Total Merit Points</h6>
                <h3 style="color: var(--primary); margin-top: 0.5rem;">{{ $stats['total_points'] }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-custom p-3 text-center">
                <h6 style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em;">Contribution Hours</h6>
                <h3 style="color: var(--primary); margin-top: 0.5rem;">{{ number_format($stats['total_hours'], 2) }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-custom p-3 text-center">
                <h6 style="color: var(--muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em;">Certification Level</h6>
                <h3 style="color: var(--accent); margin-top: 0.5rem;">{{ \App\Models\Merit::getCertificationLevel($stats['total_points']) }}</h3>
            </div>
        </div>
    </div>

    <div class="card-custom p-3 mt-4">
        <form action="{{ route('merits.index') }}" method="GET" class="row g-2">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0"
                        placeholder="Search activity or organizer..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-5">
                <select name="category" class="form-select">
                    <option value="all">All Categories</option>
                    @foreach(\App\Models\Merit::meritCategories() as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                        {{ $cat }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>

    @if($merits->isEmpty())
    <div class="card-custom p-5 mt-4 text-center">
        <i class="bi bi-clipboard-x text-muted" style="font-size: 3rem;"></i>
        <p class="mt-3 text-muted">No merit records found. Try adjusting your filters or add a new record.</p>
    </div>
    @else
    <div class="card-custom mt-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4" style="font-size: 0.75rem; text-transform: uppercase; color: var(--muted);">Activity</th>
                        @if(Auth::user()->isAdmin())
                        <th style="font-size: 0.75rem; text-transform: uppercase; color: var(--muted);">Student</th>
                        @endif
                        <th style="font-size: 0.75rem; text-transform: uppercase; color: var(--muted);">Category</th>
                        <th class="text-center" style="font-size: 0.75rem; text-transform: uppercase; color: var(--muted);">Points</th>
                        <th class="text-center" style="font-size: 0.75rem; text-transform: uppercase; color: var(--muted);">Date</th>
                        <th class="text-end pe-4" style="font-size: 0.75rem; text-transform: uppercase; color: var(--muted);">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($merits as $merit)
                    <tr>
                        <td class="ps-4">
                            <a href="{{ route('merits.show', $merit) }}" class="fw-bold text-decoration-none text-dark text-primary-hover">
                                {{ $merit->activity_name }}
                            </a>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $merit->organizer }}</div>
                        </td>

                        @if(Auth::user()->isAdmin())
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                    <i class="bi bi-person text-secondary"></i>
                                </div>
                                <span style="font-size: 0.9rem;">{{ $merit->user->name ?? 'System' }}</span>
                            </div>
                        </td>
                        @endif

                        <td>
                            <span class="badge rounded-pill bg-light text-dark border fw-normal">
                                {{ Str::limit($merit->category, 25) }}
                            </span>
                        </td>
                        <td class="text-center fw-bold text-success">+{{ $merit->merit_points }}</td>
                        <td class="text-center text-muted" style="font-size: 0.9rem;">
                            {{ $merit->start_date->format('d M Y') }}
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('merits.show', $merit) }}" class="btn btn-sm" style="background:#e0f2fe;color:#0369a1;border-radius:6px;padding:4px 10px" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('merits.edit', $merit) }}" class="btn btn-sm" style="background:#fff7e6;color:#7a4a00;border-radius:6px;padding:4px 10px" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('merits.destroy', $merit) }}" method="POST" onsubmit="return confirm('Delete this record?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm" style="background:#fdeaea;color:var(--danger);border-radius:6px;padding:4px 10px" title="Delete">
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

    <div class="mt-4 d-flex justify-content-center">
        {{ $merits->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

<style>
    .text-primary-hover:hover {
        color: var(--primary) !important;
        text-decoration: underline !important;
    }

    .table td {
        padding-top: 1rem;
        padding-bottom: 1rem;
    }
</style>
@endsection