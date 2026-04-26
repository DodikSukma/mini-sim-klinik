@extends('layouts.app')

@section('title', 'Dashboard Dokter')

@section('content')
    <div class="page-header">
        <div class="page-icon"><i class="fas fa-user-md"></i></div>
        <div>
            <h3>Dashboard Dokter</h3>
            <p>Ringkasan jadwal praktik dan rekam medis pasien</p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(16,185,129,0.1);color:var(--medical-green);"><i
                            class="fas fa-notes-medical"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['emr_hari_ini'] }}</div>
                        <div class="stat-label mt-1">EMR Hari Ini</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(6,182,212,0.1);color:#06b6d4;"><i
                            class="fas fa-calendar-check"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['emr_bulan'] }}</div>
                        <div class="stat-label mt-1">EMR Bulan Ini</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(59,130,246,0.1);color:#3b82f6;"><i
                            class="fas fa-clock"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['jadwal_aktif'] }}</div>
                        <div class="stat-label mt-1">Jadwal Aktif</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(245,158,11,0.1);color:#f59e0b;"><i
                            class="fas fa-bell"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['reservasi_menunggu'] }}</div>
                        <div class="stat-label mt-1">Reservasi Menunggu</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-medical">
        <div class="card-header">
            <i class="fas fa-history text-primary me-2"></i>5 EMR Terakhir
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Pasien</th>
                            <th>Diagnosa</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($emrTerakhir as $emr)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-calendar-alt me-2" style="color:var(--medical-green);"></i>
                                        {{ $emr->tanggal->format('d M Y') }}
                                    </div>
                                </td>
                                <td><strong>{{ $emr->pasien->nama ?? '-' }}</strong></td>
                                <td><span class="text-muted">{{ \Illuminate\Support\Str::limit($emr->diagnosa, 60) }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('dokter.rekam-medis.print', $emr->id) }}" target="_blank"
                                        class="btn-action btn-action-print" title="Cetak Rekam Medis">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4"><i class="fas fa-folder-open me-2"></i>Belum
                                    ada Electronic Medical Record (EMR).</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3 d-flex gap-2 flex-wrap">
                <a href="{{ route('dokter.pasien.index') }}" class="btn btn-medical">
                    <i class="fas fa-users me-1"></i>Daftar Pasien (EMR)
                </a>
                <a href="{{ route('dokter.rekam-medis.index') }}" class="btn btn-outline-success d-none">
                    <i class="fas fa-notes-medical me-1"></i>Rekam Medis Lama
                </a>
            </div>
        </div>
    </div>
@endsection