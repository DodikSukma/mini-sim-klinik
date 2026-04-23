@extends('layouts.app')

@section('title', 'Dashboard Apoteker')

@section('content')
    <div class="d-flex align-items-center mb-4">
        <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 50px; height: 50px;">
            <i class="fas fa-prescription-bottle-alt fa-lg"></i>
        </div>
        <div>
            <h3 class="mb-0 fw-bold" style="color: var(--medical-dark-green);">Dashboard Apoteker</h3>
            <p class="text-muted mb-0">Kelola stok obat dan pantau antrean resep hari ini</p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-bell fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['resep_baru'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Resep Baru</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-spinner fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['resep_diproses'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Sedang Diproses</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['resep_siap'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Siap Diserahkan</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-calendar-day fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['resep_hari_ini'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Resep Hari Ini</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-medical mt-4">
        <div class="card-header border-bottom-0 pb-0 bg-transparent mt-3 ms-2">
            <h5 class="fw-bold mb-0" style="color: var(--medical-dark-green);"><i class="fas fa-triangle-exclamation text-danger me-2"></i>Obat dengan Stok Rendah (&le; 10)</h5>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="table-light">
                        <tr>
                            <th class="bg-white text-muted">Nama Obat</th>
                            <th class="bg-white text-muted">Jenis</th>
                            <th class="bg-white text-muted text-center">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($obatStokRendah as $obat)
                            <tr>
                                <td><strong class="text-dark">{{ $obat->nama_obat }}</strong></td>
                                <td><span class="badge bg-light text-dark border">{{ ucfirst($obat->jenis) }}</span></td>
                                <td class="text-center">
                                    @if($obat->stok > 0)
                                        <span class="badge bg-warning bg-opacity-25 text-dark border border-warning px-3 py-2">{{ $obat->stok }} tersisa</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 py-2">Habis</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-success py-4"><i class="fas fa-check-circle me-2"></i>Stok aman - tidak ada obat yang mencapai batas rendah.</td></tr>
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
