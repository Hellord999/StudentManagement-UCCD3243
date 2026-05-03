@extends('layouts.app')

@section('title', $event->event_name)

@section('content')

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb" style="font-size:0.82rem;margin-bottom:0.6rem">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('events.index') }}" style="color:rgba(255,255,255,0.65)">My Events</a>
                </li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.9)">{{ Str::limit($event->event_name, 50) }}</li>
            </ol>
        </nav>
        <h1>{{ $event->event_name }}</h1>
        <p class="subtitle">
            <span class="badge-type" style="background:rgba(255,255,255,0.15);color:#fff">{{ $event->event_type }}</span>
            &nbsp;·&nbsp;
            <span class="badge-role" style="background:rgba(232,168,56,0.25);color:var(--accent)">{{ $event->participation_role }}</span>
        </p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-custom p-4 mb-4">
                <h6 style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);margin-bottom:1.2rem">
                    Event Details
                </h6>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <p class="form-label mb-1">Event Name</p>
                        <p class="mb-0 fw-semibold">{{ $event->event_name }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="form-label mb-1">Event Type</p>
                        <span class="badge-type">{{ $event->event_type }}</span>
                    </div>
                    <div class="col-sm-6">
                        <p class="form-label mb-1">Start Date</p>
                        <p class="mb-0">
                            <i class="bi bi-calendar3 me-1" style="color:var(--primary)"></i>
                            {{ $event->event_date->format('d F Y') }}
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p class="form-label mb-1">End Date</p>
                        <p class="mb-0">
                            @if($event->event_end_date)
                                <i class="bi bi-calendar3-range me-1" style="color:var(--primary)"></i>
                                {{ $event->event_end_date->format('d F Y') }}
                            @else
                                <span style="color:var(--muted)">Same day</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p class="form-label mb-1">Organizer</p>
                        <p class="mb-0">
                            <i class="bi bi-building me-1" style="color:var(--primary)"></i>
                            {{ $event->organizer }}
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p class="form-label mb-1">Venue</p>
                        <p class="mb-0">
                            <i class="bi bi-geo-alt me-1" style="color:var(--primary)"></i>
                            {{ $event->venue }}
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p class="form-label mb-1">My Participation Role</p>
                        <span class="badge-role">{{ $event->participation_role }}</span>
                    </div>
                    <div class="col-sm-6">
                        <p class="form-label mb-1">Record Added</p>
                        <p class="mb-0" style="color:var(--muted);font-size:0.85rem">
                            {{ $event->created_at->format('d M Y, h:i A') }}
                        </p>
                    </div>
                </div>

                @if($event->description)
                    <hr style="border-color:var(--border);margin:1.4rem 0">
                    <p class="form-label mb-1">Description / Notes</p>
                    <p class="mb-0" style="white-space:pre-wrap;font-size:0.9rem;line-height:1.7">{{ $event->description }}</p>
                @endif
            </div>

            @if($event->attachment_path || $event->poster_path)
            <div class="card-custom p-4">
                <h6 style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);margin-bottom:1.2rem">
                    Attached Files
                </h6>
                <div class="row g-3">

                    @if($event->attachment_path)
                    <div class="col-sm-6">
                        <div style="background:var(--surface);border:1.5px solid var(--border);border-radius:10px;padding:1rem">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                @php
                                    $ext = pathinfo($event->attachment_name, PATHINFO_EXTENSION);
                                    $icon = $ext === 'pdf' ? 'bi-file-earmark-pdf-fill' : 'bi-file-earmark-word-fill';
                                    $iconColor = $ext === 'pdf' ? '#d94040' : '#2b5fad';
                                @endphp
                                <i class="bi {{ $icon }}" style="font-size:1.8rem;color:{{ $iconColor }}"></i>
                                <div>
                                    <p class="mb-0 fw-semibold" style="font-size:0.85rem">{{ $event->attachment_name }}</p>
                                    <p class="mb-0" style="font-size:0.75rem;color:var(--muted)">
                                        {{ strtoupper($ext) }} Document
                                    </p>
                                </div>
                            </div>
                            <a href="{{ Storage::url($event->attachment_path) }}"
                               target="_blank"
                               class="btn-primary-custom d-block text-center"
                               style="padding:6px;font-size:0.8rem">
                                <i class="bi bi-download me-1"></i> Download / View
                            </a>
                        </div>
                    </div>
                    @endif

                    @if($event->poster_path)
                    <div class="col-sm-6">
                        <div style="background:var(--surface);border:1.5px solid var(--border);border-radius:10px;overflow:hidden">
                            <img src="{{ Storage::url($event->poster_path) }}"
                                 alt="Event Poster"
                                 style="width:100%;height:160px;object-fit:cover;display:block">
                            <div style="padding:0.75rem">
                                <p class="mb-1 fw-semibold" style="font-size:0.85rem">
                                    <i class="bi bi-image me-1" style="color:var(--accent)"></i>
                                    Event Poster
                                </p>
                                <p class="mb-2" style="font-size:0.75rem;color:var(--muted)">{{ $event->poster_name }}</p>
                                <a href="{{ Storage::url($event->poster_path) }}"
                                   target="_blank"
                                   class="btn-accent d-block text-center"
                                   style="padding:6px;font-size:0.8rem;text-decoration:none">
                                    <i class="bi bi-arrows-fullscreen me-1"></i> View Full Size
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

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
                    <a href="{{ route('events.edit', $event) }}" class="btn-primary-custom text-center" style="text-decoration:none;padding:10px">
                        <i class="bi bi-pencil me-2"></i> Edit Event
                    </a>
                    <a href="{{ route('events.index') }}" class="btn-outline-custom text-center" style="text-decoration:none;padding:9px">
                        <i class="bi bi-arrow-left me-2"></i> Back to List
                    </a>
                    <form method="POST" action="{{ route('events.destroy', $event) }}"
                          onsubmit="return confirm('Permanently delete this event? This cannot be undone.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-100"
                                style="background:#fdeaea;color:var(--danger);border:1.5px solid #f5c6c6;border-radius:8px;padding:9px;font-size:0.875rem;font-weight:500;cursor:pointer">
                            <i class="bi bi-trash me-2"></i> Delete Event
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
                        <strong>{{ $event->event_type }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span style="color:var(--muted)">Role</span>
                        <strong>{{ $event->participation_role }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span style="color:var(--muted)">Duration</span>
                        <strong>
                            @if($event->event_end_date && $event->event_end_date != $event->event_date)
                                {{ $event->event_date->diffInDays($event->event_end_date) + 1 }} day(s)
                            @else
                                1 day
                            @endif
                        </strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span style="color:var(--muted)">Attachment</span>
                        <strong>{{ $event->attachment_path ? 'Yes' : 'No' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span style="color:var(--muted)">Poster</span>
                        <strong>{{ $event->poster_path ? 'Yes' : 'No' }}</strong>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection