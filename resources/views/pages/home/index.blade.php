@extends('layouts.app')

@section('title', 'Selamat Datang')

@push('styles')
<style>
    .hero-section {
        text-align: center;
        padding: 60px 20px 40px;
        position: relative;
    }
    .hero-icon {
        width: 100px; height: 100px;
        background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green));
        border-radius: 28px;
        display: inline-flex; align-items: center; justify-content: center;
        color: #fff; font-size: 2.5rem;
        margin-bottom: 24px;
        box-shadow: 0 12px 36px rgba(16,185,129,0.3);
        animation: float 3s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }
    .hero-section h1 {
        font-weight: 800;
        font-size: 2.8rem;
        background: linear-gradient(135deg, var(--medical-dark-green), var(--medical-green));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 12px;
        letter-spacing: -0.02em;
    }
    .hero-section .lead { color: #6b7280; font-size: 1.15rem; max-width: 560px; margin: 0 auto 32px; }
    .hero-btns .btn { padding: 12px 32px; font-size: 1rem; border-radius: 12px; }

    .feature-card {
        border: 1px solid rgba(16,185,129,0.1);
        border-radius: var(--radius-md);
        background: rgba(255,255,255,0.85);
        backdrop-filter: blur(10px);
        padding: 32px 24px;
        text-align: center;
        transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    .feature-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--medical-green), var(--medical-dark-green));
        transform: scaleX(0);
        transition: transform 0.3s;
    }
    .feature-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }
    .feature-card:hover::before { transform: scaleX(1); }
    .feature-icon {
        width: 64px; height: 64px;
        background: linear-gradient(135deg, rgba(16,185,129,0.1), rgba(4,120,87,0.08));
        border-radius: 18px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
        color: var(--medical-dark-green);
        margin-bottom: 16px;
    }
    .feature-card h6 { font-weight: 700; font-size: 1rem; color: var(--medical-text); margin-bottom: 8px; }
    .feature-card small { color: #6b7280; line-height: 1.5; }
</style>
@endpush

@section('content')
    <div class="hero-section">
        <div class="hero-icon" style="background:none;box-shadow:none;border-radius:0;width:auto;height:auto;padding:0;display:inline-block;">
            <img src="{{ asset('images/logo-klinik.png') }}" alt="SIM Klinik"
                 style="height:100px;width:auto;object-fit:contain;filter:drop-shadow(0 8px 24px rgba(16,185,129,0.3));animation:float 3s ease-in-out infinite;">
        </div>
        <h1>SIM Klinik</h1>
        <p class="lead">Sistem Informasi Manajemen Klinik Terintegrasi — Kelola kunjungan pasien, rekam medis elektronik, stok obat, dan laporan klinik dalam satu platform modern.</p>

        <div class="hero-btns d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('login') }}" class="btn btn-medical btn-lg px-5">
                <i class="fas fa-sign-in-alt me-2"></i>Login
            </a>
            <a href="{{ route('register') }}" class="btn btn-outline-success btn-lg px-5">
                <i class="fas fa-user-plus me-2"></i>Daftar Pasien
            </a>
        </div>
    </div>

    <div class="row g-4 mt-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-user-shield"></i></div>
                <h6>Admin</h6>
                <small>Kelola user, dokter, dan laporan klinik secara terpusat.</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-user-md"></i></div>
                <h6>Dokter</h6>
                <small>Input Mini EMR, diagnosa, tindakan, dan resep obat.</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-pills"></i></div>
                <h6>Apoteker</h6>
                <small>Kelola data obat & proses resep dari dokter secara real-time.</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-user-injured"></i></div>
                <h6>Pasien</h6>
                <small>Reservasi jadwal & lihat riwayat medis secara mandiri.</small>
            </div>
        </div>
    </div>
@endsection
