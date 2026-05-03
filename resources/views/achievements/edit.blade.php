@extends('layouts.app')

@section('title', 'Edit: ' . $achievement->achievement_title)

@section('content')

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb" style="font-size:0.82rem;margin-bottom:0.6rem">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('achievements.index') }}" style="color:rgba(255,255,255,0.65)">My Achievements</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('achievements.show', $achievement) }}" style="color:rgba(255,255,255,0.65)">
                        {{ Str::limit($achievement->achievement_title, 40) }}
                    </a>
                </li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.9)">Edit</li>
            </ol>
        </nav>
        <h1><i class="bi bi-pencil-square me-2" style="color:var(--accent)"></i>Edit Achievement</h1>
        <p class="subtitle">Update the details for "{{ $achievement->achievement_title }}"</p>
    </div>
</div>

<div class="container pb-5" style="max-width:900px">
    @if($errors->any())
        <div class="alert alert-flash alert-danger-custom mb-4">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @include('achievements.form', [
        'achievement' => $achievement,
        'achievementTypes' => $achievementTypes,
        'submitLabel' => 'Save Changes',
    ])
</div>
@endsection
