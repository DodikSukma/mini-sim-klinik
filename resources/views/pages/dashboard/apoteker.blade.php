@extends('layouts.app')

@section('title', 'Dashboard Apoteker')

@section('content')
    <div class="page-header">
        <div class="page-icon"><i class="fas fa-prescription-bottle-alt"></i></div>
        <div>
            <h3>Dashboard Apoteker</h3>
            <p>Kelola stok obat dan pantau antrean resep hari ini</p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(239,68,68,0.1);color:#ef4444;"><i class="fas fa-bell"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['resep_baru'] }}</div>
                        <div class="stat-label mt-1">Resep Baru</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(59,130,246,0.1);color:#3b82f6;"><i class="fas fa-spinner"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['resep_diproses'] }}</div>
                        <div class="stat-label mt-1">Sedang Diproses</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(16,185,129,0.1);color:var(--medical-green);"><i class="fas fa-check-circle"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['resep_siap'] }}</div>
                        <div class="stat-label mt-1">Siap Diserahkan</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(6,182,212,0.1);color:#06b6d4;"><i class="fas fa-calendar-day"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['resep_hari_ini'] }}</div>
                        <div class="stat-label mt-1">Resep Hari Ini</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-medical">
        <div class="card-header">
            <i class="fas fa-triangle-exclamation text-danger me-2"></i>Obat dengan Stok Rendah (&le; 10)
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama Obat</th>
                            <th>Jenis</th>
                            <th class="text-center">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($obatStokRendah as $obat)
                            <tr>
                                <td><strong>{{ $obat->nama_obat }}</strong></td>
                                <td><span class="badge" style="background:rgba(16,185,129,0.1);color:var(--medical-dark-green);border:1px solid rgba(16,185,129,0.2);">{{ ucfirst($obat->jenis) }}</span></td>
                                <td class="text-center">
                                    @if($obat->stok > 0)
                                        <span class="badge" style="background:rgba(245,158,11,0.15);color:#92400e;border:1px solid rgba(245,158,11,0.3);">{{ $obat->stok }} tersisa</span>
                                    @else
                                        <span class="badge" style="background:rgba(239,68,68,0.1);color:#dc2626;border:1px solid rgba(239,68,68,0.2);">Habis</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center py-4" style="color:var(--medical-green);"><i class="fas fa-check-circle me-2"></i>Stok aman - tidak ada obat yang mencapai batas rendah.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                <a href="{{ route('apoteker.obat.index') }}" class="btn btn-medical">
                    <i class="fas fa-pills me-1"></i>Kelola Master Obat
                </a>
            </div>
        </div>
    </div>
@endsection
