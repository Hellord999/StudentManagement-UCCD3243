@php $isEdit = isset($merit) && $merit->exists; @endphp

<form method="POST" action="{{ $isEdit ? route('merits.update', $merit) : route('merits.store') }}" enctype="multipart/form-data">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="card-custom p-4 mb-4">
        <h6 style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);margin-bottom:1.4rem">Activity Details</h6>
        
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Activity Name <span class="text-danger">*</span></label>
                <input type="text" name="activity_name" class="form-control @error('activity_name') is-invalid @enderror" 
                       value="{{ old('activity_name', $merit->activity_name ?? '') }}" placeholder="e.g. Volunteer for Blood Donation">
            </div>

            <div class="col-md-6">
                <label class="form-label">Category <span class="text-danger">*</span></label>
                <select name="category" class="form-select @error('category') is-invalid @enderror">
                    @foreach(\App\Models\Merit::meritCategories() as $cat)
                        <option value="{{ $cat }}" {{ old('category', $merit->category ?? '') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Hours <span class="text-danger">*</span></label>
                <input type="number" step="0.5" name="hours" class="form-control @error('hours') is-invalid @enderror" 
                       value="{{ old('hours', $merit->hours ?? '') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Merit Points <span class="text-danger">*</span></label>
                <input type="number" name="merit_points" class="form-control @error('merit_points') is-invalid @enderror" 
                       value="{{ old('merit_points', $merit->merit_points ?? '') }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Date <span class="text-danger">*</span></label>
                <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" 
                       value="{{ old('start_date', isset($merit) && $merit->start_date ? $merit->start_date->format('Y-m-d') : '') }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Organizer <span class="text-danger">*</span></label>
                <input type="text" name="organizer" class="form-control @error('organizer') is-invalid @enderror" 
                       value="{{ old('organizer', $merit->organizer ?? '') }}">
            </div>

            <div class="col-12 mt-4">
                <label class="form-label">Activity Description (Optional)</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3" 
                          placeholder="Briefly describe the activity and your involvement...">{{ old('description', $merit->description ?? '') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    <div class="card-custom p-4 mb-4">
        <label class="form-label">Evidence / Proof (PDF/JPG/PNG)</label>
        <div id="proofZone" class="upload-zone p-4 text-center border-dashed rounded" style="cursor: pointer; background: #fafafa;">
            <input type="file" name="proof" id="proof" class="d-none">
            <i class="bi bi-cloud-arrow-up fs-2 text-muted"></i>
            <p id="proofLabel" class="mb-0 mt-2 text-muted">Click to upload proof of activity</p>
            @if(isset($merit) && $merit->proof_name)
                <small class="text-success mt-2 d-block">Current: {{ $merit->proof_name }}</small>
            @endif
        </div>
    </div>

    <div class="d-flex gap-3 justify-content-end">
        <a href="{{ route('merits.index') }}" class="btn-outline-custom" style="text-decoration:none">Cancel</a>
        <button type="submit" class="btn-accent">
            <i class="bi bi-check-lg me-2"></i>Save Merit Record
        </button>
    </div>
</form>

@push('scripts')
<script>
    document.getElementById('proofZone').onclick = () => document.getElementById('proof').click();
    document.getElementById('proof').onchange = function() {
        document.getElementById('proofLabel').textContent = this.files[0] ? this.files[0].name : "Click to upload proof";
    };
</script>
@endpush