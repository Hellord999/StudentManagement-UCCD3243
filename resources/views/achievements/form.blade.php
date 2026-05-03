@php $isEdit = isset($achievement) && $achievement->exists; @endphp

<form method="POST"
      action="{{ $isEdit ? route('achievements.update', $achievement) : route('achievements.store') }}"
      enctype="multipart/form-data"
      novalidate>
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="card-custom p-4 mb-4">
        <h6 style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);margin-bottom:1.4rem">
            Achievement Information
        </h6>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label" for="achievement_title">Achievement Title <span style="color:var(--danger)">*</span></label>
                <input type="text" id="achievement_title" name="achievement_title" class="form-control @error('achievement_title') is-invalid @enderror"
                       value="{{ old('achievement_title', $achievement->achievement_title ?? '') }}"
                       placeholder="e.g. Dean's List Award 2026">
                @error('achievement_title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label" for="achievement_type">Achievement Type <span style="color:var(--danger)">*</span></label>
                <select id="achievement_type" name="achievement_type" class="form-select @error('achievement_type') is-invalid @enderror">
                    <option value="" disabled {{ old('achievement_type', $achievement->achievement_type ?? '') === '' ? 'selected' : '' }}>Select type...</option>
                    @foreach($achievementTypes as $type)
                        <option value="{{ $type }}" {{ old('achievement_type', $achievement->achievement_type ?? '') === $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
                @error('achievement_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label" for="date_received">Date Received <span style="color:var(--danger)">*</span></label>
                <input type="date" id="date_received" name="date_received" class="form-control @error('date_received') is-invalid @enderror"
                       value="{{ old('date_received', isset($achievement->date_received) ? $achievement->date_received->format('Y-m-d') : '') }}">
                @error('date_received')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label" for="issuer">Issuer / Organization <span style="color:var(--danger)">*</span></label>
                <input type="text" id="issuer" name="issuer" class="form-control @error('issuer') is-invalid @enderror"
                       value="{{ old('issuer', $achievement->issuer ?? '') }}"
                       placeholder="e.g. Faculty of ICT, UTAR">
                @error('issuer')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label" for="description">Description / Notes <span style="color:var(--muted);font-weight:400">(optional)</span></label>
                <textarea id="description" name="description" rows="4"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Briefly describe the achievement, award criteria, or recognition received..."
                          maxlength="2000">{{ old('description', $achievement->description ?? '') }}</textarea>
                <span class="form-text">Max 2000 characters.</span>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="card-custom p-4 mb-4">
        <h6 style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);margin-bottom:1.4rem">
            Certificate / Proof
        </h6>

        @if($isEdit && $achievement->certificate_path)
            <div class="mb-3 p-2" style="background:#f0f5ff;border-radius:8px;font-size:0.82rem">
                <i class="bi bi-paperclip me-1" style="color:var(--primary)"></i>
                <strong>Current:</strong> {{ $achievement->certificate_name }}
                <div class="mt-2 d-flex gap-2 align-items-center">
                    <a href="{{ asset('storage/' . $achievement->certificate_path) }}" target="_blank"
                       style="font-size:0.78rem;color:var(--primary)">
                        <i class="bi bi-eye me-1"></i>View
                    </a>
                    <label class="d-flex align-items-center gap-1" style="margin:0;cursor:pointer;font-size:0.78rem;color:var(--danger)">
                        <input type="checkbox" name="remove_certificate" value="1"
                               {{ old('remove_certificate') ? 'checked' : '' }}>
                        Remove file
                    </label>
                </div>
            </div>
        @endif

        <div class="upload-zone" id="certificateZone" onclick="document.getElementById('certificate').click()">
            <i class="bi bi-file-earmark-arrow-up"></i>
            <p id="certificateLabel">
                @if($isEdit && $achievement->certificate_path)
                    Click to replace certificate or proof
                @else
                    Click to upload certificate or proof
                @endif
            </p>
            <p style="font-size:0.73rem">PDF, DOC, DOCX, JPG, JPEG, PNG &nbsp;|&nbsp; Max 10MB</p>
            <input type="file" id="certificate" name="certificate" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
        </div>
        @error('certificate')
            <div class="text-danger mt-1" style="font-size:0.82rem">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex gap-3 justify-content-end">
        <a href="{{ $isEdit ? route('achievements.show', $achievement) : route('achievements.index') }}"
           class="btn-outline-custom" style="text-decoration:none;padding:10px 20px">
            Cancel
        </a>
        <button type="submit" class="btn-accent" style="padding:10px 28px;font-size:0.95rem">
            <i class="bi bi-check-lg me-2"></i>{{ $submitLabel ?? 'Save Achievement' }}
        </button>
    </div>
</form>

@push('scripts')
<script>
    document.getElementById('certificate').addEventListener('change', function () {
        const name = this.files[0]?.name ?? '';
        document.getElementById('certificateLabel').textContent = name || 'Click to upload certificate or proof';
        if (name) {
            document.getElementById('certificateZone').style.borderColor = 'var(--accent)';
        }
    });

    ['dragover','dragleave','drop'].forEach(ev => {
        document.getElementById('certificateZone').addEventListener(ev, function(e) {
            e.preventDefault();
            this.classList.toggle('drag-over', ev === 'dragover');
            if (ev === 'drop') {
                document.getElementById('certificate').files = e.dataTransfer.files;
                document.getElementById('certificate').dispatchEvent(new Event('change'));
            }
        });
    });
</script>
@endpush
