@extends('layouts.app')

@section('title', 'Selamat Datang')

@section('content')
    <div class="text-center py-5">
        <i class="fas fa-clinic-medical fa-4x text-success mb-3"></i>
        <h1 class="fw-bold text-success">SIM Klinik</h1>
        <p class="lead text-muted">Sistem Informasi Manajemen Klinik Terintegrasi</p>
        <p class="text-muted mx-auto" style="max-width: 600px;">
            Kelola kunjungan pasien, rekam medis elektronik, stok obat, dan laporan klinik
            dalam satu sistem modern yang mudah digunakan.
        </p>

        <div class="mt-4">
            <a href="{{ route('login') }}" class="btn btn-medical btn-lg px-4 me-2">
                <i class="fas fa-sign-in-alt me-1"></i> Login
            </a>
            <a href="{{ route('register') }}" class="btn btn-outline-success btn-lg px-4">
                <i class="fas fa-user-plus me-1"></i> Daftar Pasien
            </a>
        </div>
    </div>

    <div class="row g-4 mt-4">
        <div class="col-md-3">
            <div class="card card-medical text-center h-100">
                <div class="card-body">
                    <i class="fas fa-user-shield fa-2x text-success mb-2"></i>
                    <h6 class="fw-bold">Admin</h6>
                    <small class="text-muted">Kelola user, dokter, dan laporan klinik.</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-medical text-center h-100">
                <div class="card-body">
                    <i class="fas fa-user-md fa-2x text-success mb-2"></i>
                    <h6 class="fw-bold">Dokter</h6>
                    <small class="text-muted">Input Mini EMR, diagnosa, dan resep.</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-medical text-center h-100">
                <div class="card-body">
                    <i class="fas fa-pills fa-2x text-success mb-2"></i>
                    <h6 class="fw-bold">Apoteker</h6>
                    <small class="text-muted">Kelola obat & proses resep dokter.</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-medical text-center h-100">
                <div class="card-body">
                    <i class="fas fa-user-injured fa-2x text-success mb-2"></i>
                    <h6 class="fw-bold">Pasien</h6>
                    <small class="text-muted">Reservasi & lihat riwayat medis sendiri.</small>
                </div>
            </div>
        </div>
    </div>
@endsection
