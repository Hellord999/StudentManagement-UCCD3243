@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb" style="font-size:0.82rem;margin-bottom:0.6rem">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('merits.index') }}" class="text-white-50">Merit Tracker</a></li>
                <li class="breadcrumb-item active text-white">{{ Str::limit($merit->activity_name, 30) }}</li>
            </ol>
        </nav>
        <h1>{{ $merit->activity_name }}</h1>
        <p class="subtitle">{{ $merit->category }}</p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-custom p-4">
                <h6 class="text-muted text-uppercase mb-4" style="font-size: 0.75rem; letter-spacing: 1px;">Activity Description</h6>
                <p class="mb-4">{{ $merit->description ?: 'No description provided.' }}</p>

                @if($merit->proof_path)
                <h6 class="text-muted text-uppercase mb-3" style="font-size: 0.75rem; letter-spacing: 1px;">Evidence / Proof</h6>
                <div class="p-3 border rounded d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-file-earmark-check me-2"></i>{{ $merit->proof_name }}</span>
                    <a href="{{ Storage::url($merit->proof_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">View File</a>
                </div>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-custom p-4 mb-4">
                <h6 class="text-muted text-uppercase mb-3" style="font-size: 0.75rem;">Summary</h6>
                <ul class="list-unstyled mb-0">
                    <li class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Merit Points:</span>
                        <span class="fw-bold text-success">+{{ $merit->merit_points }}</span>
                    </li>
                    <li class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Hours:</span>
                        <span class="fw-bold">{{ $merit->hours }} hrs</span>
                    </li>
                    <li class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Date:</span>
                        <span>{{ $merit->start_date->format('d M Y') }}</span>
                    </li>
                    <hr>
                    <li class="d-flex justify-content-between">
                        <span class="text-muted">Organizer:</span>
                        <span class="text-end">{{ $merit->organizer }}</span>
                    </li>
                </ul>
            </div>

            <div class="d-grid gap-2">
                <a href="{{ route('merits.edit', $merit) }}" class="btn btn-primary">Edit Record</a>
                 <a href="{{ route('merits.index') }}" class="btn-outline-custom text-center" style="text-decoration:none;padding:9px">
                        <i class="bi bi-arrow-left me-2"></i> Back to List
                    </a>
                <form action="{{ route('merits.destroy', $merit) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">Delete Record</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection