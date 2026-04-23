@extends('layouts.app')

@section('title', 'Riwayat Rekam Medis')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
            <i class="fas fa-history"></i>
        </div>
        <h3 class="page-title">Riwayat Rekam Medis Saya</h3>
    </div>

    <div class="card card-medical mb-4">
        <div class="card-body py-3">
            <div class="d-flex align-items-center gap-3 p-3" style="background:rgba(6,182,212,0.06);border-radius:var(--radius-sm);border:1px solid rgba(6,182,212,0.15);">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:#06b6d4;color:#fff;">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div style="color:#155e75;font-size:0.9rem;">
                    Anda hanya dapat melihat riwayat rekam medis milik Anda sendiri (read-only).
                </div>
            </div>
        </div>
    </div>

    <div class="card card-medical">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table align-middle">
                    <thead>
                        <tr>
                            <th>#</th><th>Tanggal</th><th>Dokter</th>
                            <th>Keluhan</th><th>Diagnosa</th><th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $i => $emr)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $emr->tanggal->format('d M Y') }}</td>
                                <td>dr. {{ $emr->dokter->name ?? '-' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($emr->keluhan, 40) }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($emr->diagnosa, 40) }}</td>
                                <td class="text-center">
                                    <a href="{{ route('pasien.riwayat.show', $emr->id) }}"
                                       class="btn-action btn-action-view" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada riwayat kunjungan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
