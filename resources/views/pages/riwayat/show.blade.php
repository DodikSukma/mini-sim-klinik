@extends('layouts.app')

@section('title', 'Detail Rekam Medis')

@section('content')
    <h3 class="page-title"><i class="fas fa-file-medical me-2"></i>Detail Kunjungan</h3>

    <div class="card card-medical">
        <div class="card-header">
            Kunjungan tanggal <strong>{{ $emr->tanggal->format('d F Y') }}</strong>
            — dr. {{ $emr->dokter->name ?? '-' }}
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Keluhan</label>
                    <div class="p-2 border rounded bg-light">{{ $emr->keluhan }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Diagnosa</label>
                    <div class="p-2 border rounded bg-light">{{ $emr->diagnosa }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Tindakan</label>
                    <div class="p-2 border rounded bg-light">{{ $emr->tindakan }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Resep (Catatan Umum)</label>
                    <div class="p-2 border rounded bg-light">{{ $emr->resep ?? '-' }}</div>
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold">Detail Obat Resep</label>
                    <table class="table table-sm table-bordered">
                        <thead class="table-success">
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

            <div class="text-end mt-3">
                <a href="{{ route('pasien.riwayat') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>
@endsection
