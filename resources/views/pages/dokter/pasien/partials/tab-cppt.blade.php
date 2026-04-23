{{-- Tab CPPT / SOAP: split col kiri (input) — col kanan (history) --}}

<div class="split-col">

    {{-- =============== KIRI: INPUT CPPT =============== --}}
    <div class="col-form">
        <h6><i class="fas fa-pen-to-square me-1"></i>Input CPPT / SOAP</h6>

        <form action="{{ route('dokter.pasien.cppt.store', $pasien->id) }}" method="POST" class="ajax-form">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold">
                    <span class="badge bg-info me-1">S</span>Subjektif <small class="text-muted">(keluhan pasien)</small>
                </label>
                <textarea name="subjektif" class="form-control" rows="3" required
                          placeholder="Contoh: pasien mengeluh demam 3 hari, nyeri kepala..."></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">
                    <span class="badge bg-primary me-1">O</span>Objektif <small class="text-muted">(pemeriksaan fisik/lab)</small>
                </label>
                <textarea name="objektif" class="form-control" rows="3" required
                          placeholder="Contoh: TD 130/90, suhu 38.5°C, nadi 90x/menit..."></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">
                    <span class="badge bg-warning me-1">A</span>Assessment <small class="text-muted">(diagnosa)</small>
                </label>
                <textarea name="assessment" class="form-control" rows="3" required
                          placeholder="Contoh: Observasi febris et causa suspect viral infection..."></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">
                    <span class="badge bg-success me-1">P</span>Plan <small class="text-muted">(rencana terapi)</small>
                </label>
                <textarea name="plan" class="form-control" rows="3" required
                          placeholder="Contoh: Paracetamol 3x500mg, istirahat, cek DL 2 hari lagi..."></textarea>
            </div>

            <button type="submit" class="btn btn-medical w-100">
                <i class="fas fa-save me-1"></i>Simpan CPPT
            </button>
        </form>
    </div>

    {{-- =============== KANAN: HISTORY CPPT =============== --}}
    <div class="col-history">
        <h6><i class="fas fa-clock-rotate-left me-1"></i>Riwayat CPPT</h6>

        @forelse($cppts as $c)
            <div class="history-entry">
                <div class="entry-meta">
                    <strong><i class="fas fa-user-md me-1"></i>{{ $c->dokter->name }}</strong>
                    <span class="float-end">{{ $c->created_at->format('d-m-Y H:i') }}</span>
                </div>
                <div class="soap-row"><strong>Subjektif:</strong> {{ $c->subjektif }}</div>
                <div class="soap-row"><strong>Objektif:</strong> {{ $c->objektif }}</div>
                <div class="soap-row"><strong>Assessment:</strong> {{ $c->assessment }}</div>
                <div class="soap-row"><strong>Plan:</strong> {{ $c->plan }}</div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fas fa-notes-medical"></i>
                <p class="small mb-0">Belum ada catatan CPPT untuk pasien ini.</p>
            </div>
        @endforelse
    </div>
</div>
