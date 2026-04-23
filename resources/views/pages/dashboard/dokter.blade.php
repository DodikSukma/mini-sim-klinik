@extends('layouts.app')

@section('title', 'Dashboard Dokter')

@section('content')
    <div class="d-flex align-items-center mb-4">
        <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 50px; height: 50px;">
            <i class="fas fa-user-md fa-lg"></i>
        </div>
        <div>
            <h3 class="mb-0 fw-bold" style="color: var(--medical-dark-green);">Dashboard Dokter</h3>
            <p class="text-muted mb-0">Ringkasan jadwal praktik dan rekam medis pasien</p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-notes-medical fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['emr_hari_ini'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">EMR Hari Ini</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-calendar-check fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['emr_bulan'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">EMR Bulan Ini</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['jadwal_aktif'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Jadwal Aktif</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-bell fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['reservasi_menunggu'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Reservasi Menunggu</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-medical mt-4">
        <div class="card-header border-bottom-0 pb-0 bg-transparent mt-3 ms-2">
            <h5 class="fw-bold mb-0" style="color: var(--medical-dark-green);"><i class="fas fa-history text-primary me-2"></i>5 EMR Terakhir</h5>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="table-light">
                        <tr>
                            <th class="bg-white text-muted">Tanggal</th>
                            <th class="bg-white text-muted">Pasien</th>
                            <th class="bg-white text-muted">Diagnosa</th>
                            <th class="bg-white text-muted text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($emrTerakhir as $emr)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-calendar-alt text-success me-2"></i>
                                        {{ $emr->tanggal->format('d M Y') }}
                                    </div>
                                </td>
                                <td><strong class="text-dark">{{ $emr->pasien->nama ?? '-' }}</strong></td>
                                <td><span class="text-muted">{{ \Illuminate\Support\Str::limit($emr->diagnosa, 60) }}</span></td>
                                <td class="text-center">
                                    <a href="{{ route('dokter.rekam-medis.print', $emr->id) }}" target="_blank"
                                       class="btn btn-sm btn-outline-success rounded-pill px-3" title="Cetak Rekam Medis">
                                        <i class="fas fa-print me-1"></i> Cetak
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4"><i class="fas fa-folder-open me-2"></i>Belum ada Electronic Medical Record (EMR).</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3 d-flex gap-2 flex-wrap">
                <a href="{{ route('dokter.pasien.index') }}" class="btn btn-medical">
                    <i class="fas fa-users me-1"></i>Daftar Pasien (EMR)
                </a>
                <a href="{{ route('dokter.rekam-medis.index') }}" class="btn btn-outline-success">
                    <i class="fas fa-notes-medical me-1"></i>Rekam Medis Lama
                </a>
            </div>
        </div>
    </div>
@endsection
