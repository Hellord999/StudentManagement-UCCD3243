@php $isEdit = isset($event) && $event->exists; @endphp

<form method="POST"
      action="{{ $isEdit ? route('events.update', $event) : route('events.store') }}"
      enctype="multipart/form-data"
      novalidate>
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="card-custom p-4 mb-4">
        <h6 style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);margin-bottom:1.4rem">
            Basic Information
        </h6>

        <div class="row g-3">

            <div class="col-12">
                <label class="form-label" for="event_name">Event Name <span style="color:var(--danger)">*</span></label>
                <input type="text" id="event_name" name="event_name" class="form-control @error('event_name') is-invalid @enderror"
                       value="{{ old('event_name', $event->event_name ?? '') }}"
                       placeholder="e.g. National Robotics Competition 2026">
                @error('event_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label" for="event_type">Event Type <span style="color:var(--danger)">*</span></label>
                <select id="event_type" name="event_type" class="form-select @error('event_type') is-invalid @enderror">
                    <option value="" disabled {{ old('event_type', $event->event_type?->value ?? '') === '' ? 'selected' : '' }}>Select type…</option>
                    @foreach($eventTypes as $type)
                        <option value="{{ $type }}" {{ old('event_type', $event->event_type?->value ?? '') === $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
                @error('event_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label" for="participation_role">My Participation Role <span style="color:var(--danger)">*</span></label>
                <select id="participation_role" name="participation_role" class="form-select @error('participation_role') is-invalid @enderror">
                    <option value="" disabled {{ old('participation_role', $event->participation_role?->value ?? '') === '' ? 'selected' : '' }}>Select role…</option>
                    @foreach($roles as $role)
                        <option value="{{ $role }}" {{ old('participation_role', $event->participation_role?->value ?? '') === $role ? 'selected' : '' }}>
                            {{ $role }}
                        </option>
                    @endforeach
                </select>
                @error('participation_role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label" for="event_date">Start Date <span style="color:var(--danger)">*</span></label>
                <input type="date" id="event_date" name="event_date" class="form-control @error('event_date') is-invalid @enderror"
                       value="{{ old('event_date', isset($event->event_date) ? $event->event_date->format('Y-m-d') : '') }}">
                @error('event_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label" for="event_end_date">End Date <span style="color:var(--muted);font-weight:400">(optional)</span></label>
                <input type="date" id="event_end_date" name="event_end_date" class="form-control @error('event_end_date') is-invalid @enderror"
                       value="{{ old('event_end_date', isset($event->event_end_date) ? optional($event->event_end_date)->format('Y-m-d') : '') }}">
                <span class="form-text">Leave blank if it's a single-day event.</span>
                @error('event_end_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label" for="organizer">Organizer <span style="color:var(--danger)">*</span></label>
                <input type="text" id="organizer" name="organizer" class="form-control @error('organizer') is-invalid @enderror"
                       value="{{ old('organizer', $event->organizer ?? '') }}"
                       placeholder="e.g. Faculty of ICT, UTAR">
                @error('organizer')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label" for="venue">Venue <span style="color:var(--danger)">*</span></label>
                <input type="text" id="venue" name="venue" class="form-control @error('venue') is-invalid @enderror"
                       value="{{ old('venue', $event->venue ?? '') }}"
                       placeholder="e.g. UTAR Kampar Campus, DK1">
                @error('venue')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label" for="description">Description / Notes <span style="color:var(--muted);font-weight:400">(optional)</span></label>
                <textarea id="description" name="description" rows="4"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Brief description of the event, what you did, or any notable highlights…"
                          maxlength="2000">{{ old('description', $event->description ?? '') }}</textarea>
                <span class="form-text">Max 2000 characters.</span>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>

    <div class="card-custom p-4 mb-4">
        <h6 style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);margin-bottom:1.4rem">
            Attachments
        </h6>

        <div class="row g-4">

            <div class="col-md-6">
                <label class="form-label">Document Attachment</label>

                @if($isEdit && $event->attachment_path)
                    <div class="mb-2 p-2" style="background:#f0f5ff;border-radius:8px;font-size:0.82rem">
                        <i class="bi bi-paperclip me-1" style="color:var(--primary)"></i>
                        <strong>Current:</strong> {{ $event->attachment_name }}
                        <div class="mt-2 d-flex gap-2 align-items-center">
                            <a href="{{ Storage::url($event->attachment_path) }}" target="_blank"
                               style="font-size:0.78rem;color:var(--primary)">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                            <label class="d-flex align-items-center gap-1" style="margin:0;cursor:pointer;font-size:0.78rem;color:var(--danger)">
                                <input type="checkbox" name="remove_attachment" value="1"
                                       {{ old('remove_attachment') ? 'checked' : '' }}>
                                Remove file
                            </label>
                        </div>
                    </div>
                @endif

                <div class="upload-zone" id="attachZone" onclick="document.getElementById('attachment').click()">
                    <i class="bi bi-file-earmark-arrow-up"></i>
                    <p id="attachLabel">
                        @if($isEdit && $event->attachment_path)
                            Click to replace document
                        @else
                            Click to upload document
                        @endif
                    </p>
                    <p style="font-size:0.73rem">PDF, DOC, DOCX &nbsp;·&nbsp; Max 10MB</p>
                    <input type="file" id="attachment" name="attachment" accept=".pdf,.doc,.docx">
                </div>
                @error('attachment')
                    <div class="text-danger mt-1" style="font-size:0.82rem">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Event Poster / Image</label>

                @if($isEdit && $event->poster_path)
                    <div class="mb-2" style="border-radius:8px;overflow:hidden;border:1.5px solid var(--border)">
                        <img src="{{ Storage::url($event->poster_path) }}"
                             alt="Current Poster"
                             style="width:100%;height:100px;object-fit:cover;display:block">
                        <div class="p-2" style="background:#fffdf7;font-size:0.78rem">
                            <strong>{{ $event->poster_name }}</strong>
                            <label class="d-flex align-items-center gap-1 mt-1" style="margin:0;cursor:pointer;color:var(--danger)">
                                <input type="checkbox" name="remove_poster" value="1"
                                       {{ old('remove_poster') ? 'checked' : '' }}>
                                Remove poster
                            </label>
                        </div>
                    </div>
                @endif

                <div class="upload-zone" id="posterZone" onclick="document.getElementById('poster').click()">
                    <i class="bi bi-image"></i>
                    <p id="posterLabel">
                        @if($isEdit && $event->poster_path)
                            Click to replace poster
                        @else
                            Click to upload poster
                        @endif
                    </p>
                    <p style="font-size:0.73rem">JPG, PNG, WEBP &nbsp;·&nbsp; Max 5MB</p>
                    <input type="file" id="poster" name="poster" accept=".jpg,.jpeg,.png,.webp">
                </div>
                <div id="posterPreviewWrap" class="mt-2" style="display:none">
                    <img id="posterPreview" src="" alt="Preview"
                         style="width:100%;max-height:160px;object-fit:cover;border-radius:8px">
                </div>
                @error('poster')
                    <div class="text-danger mt-1" style="font-size:0.82rem">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>

    <div class="d-flex gap-3 justify-content-end">
        <a href="{{ $isEdit ? route('events.show', $event) : route('events.index') }}"
           class="btn-outline-custom" style="text-decoration:none;padding:10px 20px">
            Cancel
        </a>
        <button type="submit" class="btn-accent" style="padding:10px 28px;font-size:0.95rem">
            <i class="bi bi-check-lg me-2"></i>{{ $submitLabel ?? 'Save Event' }}
        </button>
    </div>

</form>

@push('scripts')
<script>
    document.getElementById('attachment').addEventListener('change', function () {
        const name = this.files[0]?.name ?? '';
        document.getElementById('attachLabel').textContent = name || 'Click to upload document';
        if (name) {
            document.getElementById('attachZone').style.borderColor = 'var(--primary)';
        }
    });

    document.getElementById('poster').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        document.getElementById('posterLabel').textContent = file.name;
        document.getElementById('posterZone').style.borderColor = 'var(--accent)';

        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById('posterPreview');
            const wrap    = document.getElementById('posterPreviewWrap');
            preview.src   = e.target.result;
            wrap.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });

    ['dragover','dragleave','drop'].forEach(ev => {
        document.getElementById('attachZone').addEventListener(ev, function(e) {
            e.preventDefault();
            this.classList.toggle('drag-over', ev === 'dragover');
            if (ev === 'drop') {
                const dt = e.dataTransfer;
                document.getElementById('attachment').files = dt.files;
                document.getElementById('attachment').dispatchEvent(new Event('change'));
            }
        });
        document.getElementById('posterZone').addEventListener(ev, function(e) {
            e.preventDefault();
            this.classList.toggle('drag-over', ev === 'dragover');
            if (ev === 'drop') {
                const dt = e.dataTransfer;
                document.getElementById('poster').files = dt.files;
                document.getElementById('poster').dispatchEvent(new Event('change'));
            }
        });
    });
</script>
@endpush