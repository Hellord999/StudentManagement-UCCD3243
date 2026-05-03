@php 
    $isEdit = isset($club) && $club->exists; 
@endphp

<form method="POST" action="{{ $isEdit ? route('clubs.update', $club) : route('clubs.store') }}" novalidate>
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="card-custom p-4 mb-4">
        <h6 style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);margin-bottom:1.4rem">
            Club Information
        </h6>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="club_name">Club / Society Name <span style="color:var(--danger)">*</span></label>
                <input type="text" id="club_name" name="club_name" class="form-control @error('club_name') is-invalid @enderror"
                       value="{{ old('club_name', $club->club_name ?? '') }}"
                       placeholder="e.g. Computer Science Society">
                @error('club_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label" for="role">My Role <span style="color:var(--danger)">*</span></label>
                <input type="text" id="role" name="role" class="form-control @error('role') is-invalid @enderror"
                       value="{{ old('role', $club->role ?? '') }}"
                       placeholder="e.g. Member, President, Secretary">
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label" for="join_date">Date Joined <span style="color:var(--danger)">*</span></label>
                <input type="date" id="join_date" name="join_date" class="form-control @error('join_date') is-invalid @enderror"
                       value="{{ old('join_date', isset($club->join_date) ? \Carbon\Carbon::parse($club->join_date)->format('Y-m-d') : '') }}">
                @error('join_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label" for="description">Description / Notes <span style="color:var(--muted);font-weight:400">(optional)</span></label>
                <textarea id="description" name="description" rows="4"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Brief description of your responsibilities or activities in this club…"
                          maxlength="2000">{{ old('description', $club->description ?? '') }}</textarea>
                <span class="form-text">Max 2000 characters.</span>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="d-flex gap-3 justify-content-end">
        <a href="{{ $isEdit ? route('clubs.show', $club) : route('clubs.index') }}"
           class="btn-outline-custom" style="text-decoration:none;padding:10px 20px">
            Cancel
        </a>
        <button type="submit" class="btn-accent" style="padding:10px 28px;font-size:0.95rem">
            <i class="bi bi-check-lg me-2"></i>{{ $submitLabel ?? 'Save Club' }}
        </button>
    </div>
</form>