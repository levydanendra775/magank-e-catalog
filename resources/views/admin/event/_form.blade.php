@php $e = $event ?? null; @endphp

<div class="row g-4">
    <!-- Section 1: Detail Utama Event -->
    <div class="col-12">
        <div class="card border border-light-subtle shadow-sm rounded-4 p-4 mb-2">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2" style="color:var(--primary);">
                <i class="fa-solid fa-calendar-check" style="color:var(--accent);"></i> Informasi utama Event
            </h6>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Judul Event <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $e?->judul) }}" placeholder="Contoh: Festival Grebeg Suro Magetan" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Lokasi Pelaksanaan <span class="text-danger">*</span></label>
                    <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi', $e?->lokasi) }}" placeholder="Contoh: Alun-alun Kabupaten Magetan" required>
                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tanggal Event <span class="text-danger">*</span></label>
                    <input type="date"
                           name="tanggal"
                           id="tanggalEvent"
                           class="form-control @error('tanggal') is-invalid @enderror"
                           value="{{ old('tanggal', $e?->tanggal?->format('Y-m-d')) }}"
                           min="{{ $e && $e->tanggal?->isPast() && !$e->tanggal?->isToday() ? '' : date('Y-m-d') }}"
                           required>
                    <div class="form-text text-muted small">
                        <i class="fa-solid fa-circle-info me-1"></i>Pilih tanggal hari ini atau mendatang (tidak boleh kadaluwarsa).
                    </div>
                    <div id="tanggalErrorFeedback" class="invalid-feedback @error('tanggal') d-block @else d-none @enderror">
                        @error('tanggal') {{ $message }} @enderror
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Jam Pelaksanaan</label>
                    <input type="time" name="jam" class="form-control @error('jam') is-invalid @enderror" value="{{ old('jam', $e?->jam) }}">
                    @error('jam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Link Pendaftaran / Informasi URL</label>
                    <input type="url" name="link_pendaftaran" class="form-control @error('link_pendaftaran') is-invalid @enderror" value="{{ old('link_pendaftaran', $e?->link_pendaftaran) }}" placeholder="https://dinas.magetan.go.id/register-event...">
                    @error('link_pendaftaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <!-- Section 2: Deskripsi Event -->
    <div class="col-12">
        <div class="card border border-light-subtle shadow-sm rounded-4 p-4 mb-2">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2" style="color:var(--primary);">
                <i class="fa-solid fa-align-left" style="color:var(--accent);"></i> Deskripsi Lengkap
            </h6>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi Event <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="5" placeholder="Tuliskan detail susunan acara, bintang tamu, ketentuan peserta, dan informasi penting lainnya..." required>{{ old('deskripsi', $e?->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <!-- Section 3: Poster & Publikasi -->
    <div class="col-12">
        <div class="card border border-light-subtle shadow-sm rounded-4 p-4">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2" style="color:var(--primary);">
                <i class="fa-solid fa-image" style="color:var(--accent);"></i> Poster & Status
            </h6>
            <div class="row g-3">
                <div class="col-md-7">
                    <label class="form-label fw-semibold">Upload Poster Event</label>
                    <input type="file" name="poster" id="posterInput" class="form-control @error('poster') is-invalid @enderror" accept="image/*">
                    <div class="form-text">Format: JPG, PNG, WEBP (Maksimal 2MB).</div>
                    @error('poster')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="mt-3" id="previewContainer">
                        @if($e?->poster)
                            <div class="p-2 border rounded-3 bg-light d-inline-block position-relative">
                                <span class="badge bg-dark position-absolute top-0 start-0 m-2 opacity-75">Poster Saat Ini</span>
                                <img src="{{ Storage::url($e->poster) }}" id="imagePreview" class="rounded-2 object-fit-cover" style="max-height: 140px; width: auto;">
                            </div>
                        @else
                            <img id="imagePreview" class="rounded-2 object-fit-cover d-none" style="max-height: 140px; width: auto;">
                        @endif
                    </div>
                </div>

                <div class="col-md-5 d-flex align-items-center">
                    <div class="p-4 rounded-4 bg-light w-100 border">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="status" id="status" value="1" style="width: 2.5em; height: 1.3em;" {{ old('status', $e?->status ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold ms-2" for="status" style="color:var(--primary);">
                                Status Publish
                            </label>
                        </div>
                        <div class="text-muted small mt-2">
                            Jika aktif, jadwal event akan ditampilkan di halaman depan publik.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Poster Preview
        const input = document.getElementById('posterInput');
        const preview = document.getElementById('imagePreview');
        if (input && preview) {
            input.addEventListener('change', function(evt) {
                const file = evt.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.classList.remove('d-none');
                    }
                    reader.readAsDataURL(file);
                }
            });
        }

        // Validasi Live Tanggal Kadaluwarsa
        const tanggalInput = document.getElementById('tanggalEvent');
        const tanggalError = document.getElementById('tanggalErrorFeedback');
        if (tanggalInput) {
            tanggalInput.addEventListener('change', function() {
                const todayStr = '{{ date('Y-m-d') }}';
                // Jika input tanggal bernilai lebih kecil dari hari ini
                if (this.value && this.value < todayStr) {
                    this.classList.add('is-invalid');
                    if (tanggalError) {
                        tanggalError.textContent = 'Tanggal yang dipilih sudah terlewat / kadaluwarsa. Silakan pilih tanggal hari ini atau masa mendatang.';
                        tanggalError.classList.remove('d-none');
                        tanggalError.classList.add('d-block');
                    }
                } else {
                    this.classList.remove('is-invalid');
                    if (tanggalError) {
                        tanggalError.classList.add('d-none');
                        tanggalError.classList.remove('d-block');
                    }
                }
            });
        }
    });
</script>
