{{-- Tab Riwayat EMR: menampilkan semua rekam medis pasien (merged dari rekam-medis/index) --}}

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0" style="color: var(--medical-dark-green); font-weight: 700;">
        <i class="fas fa-notes-medical me-2"></i>Riwayat Rekam Medis
    </h5>
    <button class="btn btn-medical btn-sm" data-bs-toggle="modal" data-bs-target="#modalInputEmr">
        <i class="fas fa-plus me-1"></i>Input Baru
    </button>
</div>

@forelse($rekamMedis as $rm)
    <div class="form-card emr-table-row" style="border-left-color: #6366f1;">
        <div class="d-flex justify-content-between align-items-start">
            <div style="flex:1">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge" style="background:rgba(99,102,241,.1);color:#4f46e5;border:1px solid rgba(99,102,241,.2);">
                        {{ $rm->tanggal->format('d M Y') }}
                    </span>
                    <span class="form-name" style="color:#4f46e5;">Rekam Medis</span>
                </div>
                <div class="form-meta">
                    <strong>Keluhan:</strong> {{ \Illuminate\Support\Str::limit($rm->keluhan, 80) }}
                </div>
                <div class="form-meta">
                    <strong>Diagnosa:</strong>
                    <span class="badge" style="background:rgba(6,182,212,.1);color:#0e7490;border:1px solid rgba(6,182,212,.2);">
                        {{ \Illuminate\Support\Str::limit($rm->diagnosa, 50) }}
                    </span>
                </div>
                <div class="form-meta">
                    <strong>Tindakan:</strong> {{ \Illuminate\Support\Str::limit($rm->tindakan, 60) }}
                </div>
                @if($rm->resepItems->count())
                    <div class="form-meta mt-1">
                        <strong>Resep:</strong>
                        @foreach($rm->resepItems as $item)
                            <span class="badge me-1" style="background:rgba(16,185,129,.1);color:#047857;border:1px solid rgba(16,185,129,.2);">
                                {{ $item->obat->nama_obat ?? '-' }} ×{{ $item->jumlah }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="d-flex gap-1 flex-shrink-0 ms-2">
                <a href="{{ route('dokter.rekam-medis.print', $rm->id) }}" target="_blank"
                   class="btn-action btn-action-print" title="Cetak PDF">
                    <i class="fas fa-print"></i>
                </a>
                <button class="btn-action btn-action-delete btn-confirm-delete"
                        data-url="{{ route('dokter.rekam-medis.destroy', $rm->id) }}" title="Hapus">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    </div>
@empty
    <div class="empty-state">
        <i class="fas fa-folder-open"></i>
        <h6 class="mt-2">Belum ada Rekam Medis</h6>
        <p class="small">Klik <strong>Input Assesment</strong> di sidebar untuk mulai.</p>
    </div>
@endforelse
