@extends('layouts.app')

@section('title', $achievement->achievement_title)

@section('content')

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb" style="font-size:0.82rem;margin-bottom:0.6rem">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('achievements.index') }}" style="color:rgba(255,255,255,0.65)">My Achievements</a>
                </li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.9)">{{ Str::limit($achievement->achievement_title, 50) }}</li>
            </ol>
        </nav>
        <h1>{{ $achievement->achievement_title }}</h1>
        <p class="subtitle">
            <span class="badge-type" style="background:rgba(255,255,255,0.15);color:#fff">{{ $achievement->achievement_type }}</span>
        </p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-custom p-4 mb-4">
                <h6 style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);margin-bottom:1.2rem">
                    Achievement Details
                </h6>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <p class="form-label mb-1">Achievement Title</p>
                        <p class="mb-0 fw-semibold">{{ $achievement->achievement_title }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="form-label mb-1">Type</p>
                        <span class="badge-type">{{ $achievement->achievement_type }}</span>
                    </div>
                    <div class="col-sm-6">
                        <p class="form-label mb-1">Date Received</p>
                        <p class="mb-0">
                            <i class="bi bi-calendar3 me-1" style="color:var(--primary)"></i>
                            {{ $achievement->date_received->format('d F Y') }}
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p class="form-label mb-1">Issuer / Organization</p>
                        <p class="mb-0">
                            <i class="bi bi-building me-1" style="color:var(--primary)"></i>
                            {{ $achievement->issuer }}
                        </p>
                    </div>
                    @if(Auth::user()->isAdmin())
                    <div class="col-sm-6">
                        <p class="form-label mb-1">Created By</p>
                        <p class="mb-0">
                            <i class="bi bi-person me-1" style="color:var(--primary)"></i>
                            {{ $achievement->user->name }}
                        </p>
                    </div>
                    @endif
                    <div class="col-sm-6">
                        <p class="form-label mb-1">Record Added</p>
                        <p class="mb-0" style="color:var(--muted);font-size:0.85rem">
                            {{ $achievement->created_at->format('d M Y, h:i A') }}
                        </p>
                    </div>
                </div>

                @if($achievement->description)
                    <hr style="border-color:var(--border);margin:1.4rem 0">
                    <p class="form-label mb-1">Description / Notes</p>
                    <p class="mb-0" style="white-space:pre-wrap;font-size:0.9rem;line-height:1.7">{{ $achievement->description }}</p>
                @endif
            </div>

            @if($achievement->certificate_path)
            <div class="card-custom p-4">
                <h6 style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);margin-bottom:1.2rem">
                    Certificate / Proof
                </h6>
                <div style="background:var(--surface);border:1.5px solid var(--border);border-radius:10px;padding:1rem">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        @php
                            $ext = pathinfo($achievement->certificate_name, PATHINFO_EXTENSION);
                            $icon = in_array(strtolower($ext), ['jpg', 'jpeg', 'png']) ? 'bi-file-earmark-image-fill' : (strtolower($ext) === 'pdf' ? 'bi-file-earmark-pdf-fill' : 'bi-file-earmark-word-fill');
                            $iconColor = strtolower($ext) === 'pdf' ? '#d94040' : '#2b5fad';
                        @endphp
                        <i class="bi {{ $icon }}" style="font-size:1.8rem;color:{{ $iconColor }}"></i>
                        <div>
                            <p class="mb-0 fw-semibold" style="font-size:0.85rem">{{ $achievement->certificate_name }}</p>
                            <p class="mb-0" style="font-size:0.75rem;color:var(--muted)">
                                {{ strtoupper($ext) }} File
                            </p>
                        </div>
                    </div>
                    <a href="{{ asset('storage/' . $achievement->certificate_path) }}"
                       target="_blank"
                       class="btn-primary-custom d-block text-center"
                       style="padding:6px;font-size:0.8rem">
                        <i class="bi bi-download me-1"></i> Download / View
                    </a>
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card-custom p-4 mb-3">
                <h6 style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);margin-bottom:1rem">
                    Actions
                </h6>
                <div class="d-grid gap-2">
                    <a href="{{ route('achievements.edit', $achievement) }}" class="btn-primary-custom text-center" style="text-decoration:none;padding:10px">
                        <i class="bi bi-pencil me-2"></i> Edit Achievement
                    </a>
                    <a href="{{ route('achievements.index') }}" class="btn-outline-custom text-center" style="text-decoration:none;padding:9px">
                        <i class="bi bi-arrow-left me-2"></i> Back to List
                    </a>
                    <form method="POST" action="{{ route('achievements.destroy', $achievement) }}"
                          onsubmit="return confirm('Permanently delete this achievement? This cannot be undone.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-100"
                                style="background:#fdeaea;color:var(--danger);border:1.5px solid #f5c6c6;border-radius:8px;padding:9px;font-size:0.875rem;font-weight:500;cursor:pointer">
                            <i class="bi bi-trash me-2"></i> Delete Achievement
                        </button>
                    </form>
                </div>
            </div>

            <div class="card-custom p-4" style="background:linear-gradient(135deg,#f0f5ff,#fff)">
                <h6 style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);margin-bottom:1rem">
                    Summary
                </h6>
                <div class="d-flex flex-column gap-2" style="font-size:0.85rem">
                    <div class="d-flex justify-content-between">
                        <span style="color:var(--muted)">Type</span>
                        <strong>{{ $achievement->achievement_type }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span style="color:var(--muted)">Issuer</span>
                        <strong>{{ Str::limit($achievement->issuer, 20) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span style="color:var(--muted)">Proof File</span>
                        <strong>{{ $achievement->certificate_path ? 'Yes' : 'No' }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
