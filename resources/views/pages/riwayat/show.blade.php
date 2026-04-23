@extends('layouts.app')

@section('title', 'Detail Rekam Medis')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
            <i class="fas fa-file-medical"></i>
        </div>
        <div>
            <h3 class="page-title mb-0">Detail Kunjungan</h3>
            <small class="text-muted">{{ $emr->tanggal->format('d F Y') }} — dr. {{ $emr->dokter->name ?? '-' }}</small>
        </div>
    </div>

    <div class="card card-medical">
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold text-muted" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.04em;">Keluhan</label>
                    <div class="p-3 rounded-3" style="background:rgba(16,185,129,0.04);border:1px solid rgba(16,185,129,0.1);min-height:60px;">{{ $emr->keluhan }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold text-muted" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.04em;">Diagnosa</label>
                    <div class="p-3 rounded-3" style="background:rgba(16,185,129,0.04);border:1px solid rgba(16,185,129,0.1);min-height:60px;">{{ $emr->diagnosa }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold text-muted" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.04em;">Tindakan</label>
                    <div class="p-3 rounded-3" style="background:rgba(16,185,129,0.04);border:1px solid rgba(16,185,129,0.1);min-height:60px;">{{ $emr->tindakan }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold text-muted" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.04em;">Resep (Catatan Umum)</label>
                    <div class="p-3 rounded-3" style="background:rgba(16,185,129,0.04);border:1px solid rgba(16,185,129,0.1);min-height:60px;">{{ $emr->resep ?? '-' }}</div>
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold text-muted" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.04em;">Detail Obat Resep</label>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr><th>#</th><th>Nama Obat</th><th>Jumlah</th><th>Aturan Pakai</th></tr>
                            </thead>
                            <tbody>
                                @forelse($emr->resepItems as $i => $it)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $it->obat->nama_obat ?? '-' }}</td>
                                        <td>{{ $it->jumlah }} {{ $it->obat->satuan ?? '' }}</td>
                                        <td>{{ $it->aturan }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">Tidak ada resep obat.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="text-end mt-3">
                <a href="{{ route('pasien.riwayat') }}" class="btn btn-light border">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>
@endsection
