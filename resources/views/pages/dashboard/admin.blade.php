@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="d-flex align-items-center mb-4">
        <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 50px; height: 50px;">
            <i class="fas fa-gauge fa-lg"></i>
        </div>
        <div>
            <h3 class="mb-0 fw-bold" style="color: var(--medical-dark-green);">Dashboard Admin</h3>
            <p class="text-muted mb-0">Ringkasan sistem dan statistik harian klinik</p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-user-injured fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['total_pasien'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Total Pasien</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-user-md fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['total_dokter'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Total Dokter</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-user-nurse fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['total_apoteker'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Total Apoteker</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-pills fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['total_obat'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Jenis Obat</span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-calendar-day fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['kunjungan_hari'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Kunjungan Hari Ini</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-prescription-bottle fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['resep_open'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Resep Aktif</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-triangle-exclamation fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['stok_rendah'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Obat Stok Rendah</span>
                </div>
            </div>
        </div>
    </div>

    <div class="alert alert-info border-0 shadow-sm d-flex align-items-center mt-4 p-4" style="border-radius: 16px; background-color: #e0f2fe;">
        <div class="bg-info text-white rounded-circle d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 40px; height: 40px; flex-shrink: 0;">
            <i class="fas fa-info-circle fa-lg"></i>
        </div>
        <div class="text-dark">
            Sebagai admin, Anda dapat mengelola user &amp; melihat laporan. Detail rekam medis <strong>tidak dapat diakses</strong> demi menjaga kerahasiaan pasien.
        </div>
    </div>
@endsection
