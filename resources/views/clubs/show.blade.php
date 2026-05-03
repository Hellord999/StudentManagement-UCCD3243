@extends('layouts.app')

@section('title', $club->club_name)

@section('content')

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb" style="font-size:0.82rem;margin-bottom:0.6rem">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('clubs.index') }}" style="color:rgba(255,255,255,0.65)">My Clubs</a>
                </li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.9)">{{ Str::limit($club->club_name, 50) }}</li>
            </ol>
        </nav>
        <h1>{{ $club->club_name }}</h1>
        <p class="subtitle">
            <span class="badge-role" style="background:rgba(232,168,56,0.25);color:var(--accent)">{{ $club->role }}</span>
        </p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-custom p-4 mb-4">
                <h6 style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);margin-bottom:1.2rem">
                    Club Details
                </h6>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <p class="form-label mb-1">Club Name</p>
                        <p class="mb-0 fw-semibold">{{ $club->club_name }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="form-label mb-1">My Role</p>
                        <span class="badge-role">{{ $club->role }}</span>
                    </div>
                    <div class="col-sm-6">
                        <p class="form-label mb-1">Date Joined</p>
                        <p class="mb-0">
                            <i class="bi bi-calendar3 me-1" style="color:var(--primary)"></i>
                            {{ \Carbon\Carbon::parse($club->join_date)->format('d F Y') }}
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p class="form-label mb-1">Record Added</p>
                        <p class="mb-0" style="color:var(--muted);font-size:0.85rem">
                            {{ $club->created_at->format('d M Y, h:i A') }}
                        </p>
                    </div>
                </div>

                @if($club->description)
                    <hr style="border-color:var(--border);margin:1.4rem 0">
                    <p class="form-label mb-1">Description / Notes</p>
                    <p class="mb-0" style="white-space:pre-wrap;font-size:0.9rem;line-height:1.7">{{ $club->description }}</p>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-custom p-4 mb-3">
                <h6 style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);margin-bottom:1rem">
                    Actions
                </h6>
                <div class="d-grid gap-2">
                    <a href="{{ route('clubs.edit', $club) }}" class="btn-primary-custom text-center" style="text-decoration:none;padding:10px">
                        <i class="bi bi-pencil me-2"></i> Edit Club
                    </a>
                    <a href="{{ route('clubs.index') }}" class="btn-outline-custom text-center" style="text-decoration:none;padding:9px">
                        <i class="bi bi-arrow-left me-2"></i> Back to List
                    </a>
                    <form method="POST" action="{{ route('clubs.destroy', $club) }}"
                          onsubmit="return confirm('Permanently delete this club? This cannot be undone.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-100"
                                style="background:#fdeaea;color:var(--danger);border:1.5px solid #f5c6c6;border-radius:8px;padding:9px;font-size:0.875rem;font-weight:500;cursor:pointer">
                            <i class="bi bi-trash me-2"></i> Delete Club
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection