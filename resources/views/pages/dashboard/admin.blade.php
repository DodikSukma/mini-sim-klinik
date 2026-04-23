@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="page-header">
        <div class="page-icon"><i class="fas fa-gauge"></i></div>
        <div>
            <h3>Dashboard Admin</h3>
            <p>Ringkasan sistem dan statistik harian klinik</p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(16,185,129,0.1);color:var(--medical-green);"><i class="fas fa-user-injured"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['total_pasien'] }}</div>
                        <div class="stat-label mt-1">Total Pasien</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(59,130,246,0.1);color:#3b82f6;"><i class="fas fa-user-md"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['total_dokter'] }}</div>
                        <div class="stat-label mt-1">Total Dokter</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(139,92,246,0.1);color:#8b5cf6;"><i class="fas fa-user-nurse"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['total_apoteker'] }}</div>
                        <div class="stat-label mt-1">Total Apoteker</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(245,158,11,0.1);color:#f59e0b;"><i class="fas fa-pills"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['total_obat'] }}</div>
                        <div class="stat-label mt-1">Jenis Obat</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(6,182,212,0.1);color:#06b6d4;"><i class="fas fa-calendar-day"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['kunjungan_hari'] }}</div>
                        <div class="stat-label mt-1">Kunjungan Hari Ini</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(245,158,11,0.1);color:#f59e0b;"><i class="fas fa-prescription-bottle"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['resep_open'] }}</div>
                        <div class="stat-label mt-1">Resep Aktif</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(239,68,68,0.1);color:#ef4444;"><i class="fas fa-triangle-exclamation"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['stok_rendah'] }}</div>
                        <div class="stat-label mt-1">Obat Stok Rendah</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-medical">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3 p-3" style="background:rgba(6,182,212,0.06);border-radius:var(--radius-sm);border:1px solid rgba(6,182,212,0.15);">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#06b6d4;color:#fff;">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div style="color:#155e75;">
                    Sebagai admin, Anda dapat mengelola user &amp; melihat laporan. Detail rekam medis <strong>tidak dapat diakses</strong> demi menjaga kerahasiaan pasien.
                </div>
            </div>
        </div>
    </div>
@endsection
