@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <h1>Welcome, {{ Auth::user()->name }}! 👋</h1>
        <p class="subtitle">Manage your co-curricular activities</p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="card-custom h-100 p-0 overflow-hidden" style="transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                <a href="{{ route('events.index') }}" class="text-decoration-none text-dark">
                    <div style="background: linear-gradient(135deg, #1a3c5e 0%, #254d7a 100%); padding: 2rem; text-align: center; color: white;">
                        <i class="bi bi-calendar-event-fill" style="font-size: 3rem; color: #e8a838;"></i>
                    </div>
                    <div class="p-4">
                        <h5 class="mb-2" style="color: var(--primary); font-weight: 600;">Event Tracker</h5>
                        <p class="mb-0 text-muted" style="font-size: 0.85rem;"> Track and manage all your events, competitions, workshops, and seminars.</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Club Tracker Module -->
        <div class="col-md-6 col-lg-3">
            <div class="card-custom h-100 p-0 overflow-hidden" style="transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;"
                 onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 12px 32px rgba(26,60,94,0.15)'"
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow)'">
                <a href="{{ route('clubs.index') }}" class="text-decoration-none text-dark" style="display: block; height: 100%;">
                    <div style="background: linear-gradient(135deg, #1e8c5a 0%, #2ba86f 100%); padding: 2rem; text-align: center; color: white;">
                        <i class="bi bi-people-fill" style="font-size: 3rem; color: #4ade80;"></i>
                    </div>
                    <div class="p-4">
                        <h5 class="mb-2" style="color: var(--primary); font-weight: 600;">
                            <i class="bi bi-people-fill me-2" style="color: #1e8c5a;"></i>Club Tracker
                        </h5>
                        <p class="mb-0" style="font-size: 0.85rem; color: var(--muted); line-height: 1.5;">
                            Manage your club memberships and participation records.
                        </p>
                    </div>
                    </a>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card-custom h-100 p-0 overflow-hidden" style="transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                <a href="{{ route('merits.index') }}" class="text-decoration-none text-dark">
                    <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); padding: 2rem; text-align: center; color: white;">
                        <i class="bi bi-award-fill" style="font-size: 3rem; color: #fcd34d;"></i>
                    </div>
                    <div class="p-4">
                        <h5 class="mb-2" style="color: var(--primary); font-weight: 600;">Merit Tracker</h5>
                        <p class="mb-0 text-muted" style="font-size: 0.85rem;"> Track your academic and co-curricular merit points.</p>
                        @php
                            $totalMerits = Auth::user()->merits()->sum('merit_points');
                            $certLevel = \App\Models\Merit::getCertificationLevel($totalMerits);
                        @endphp
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-success-subtle text-success">{{ $certLevel }}</span>
                            <span class="fw-bold text-primary">{{ $totalMerits }} Pts</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card-custom h-100 p-0 overflow-hidden" style="transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                <a href="{{ route('achievements.index') }}" class="text-decoration-none text-dark">
                    <div style="background: linear-gradient(135deg, #d94040 0%, #e85555 100%); padding: 2rem; text-align: center; color: white;">
                        <i class="bi bi-trophy-fill" style="font-size: 3rem; color: #fbbf24;"></i>
                    </div>
                    <div class="p-4">
                        <h5 class="mb-2" style="color: var(--primary); font-weight: 600;">Achievement Tracker</h5>
                        <p class="mb-0 text-muted" style="font-size: 0.85rem;"> Showcase your achievements and accomplishments.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection