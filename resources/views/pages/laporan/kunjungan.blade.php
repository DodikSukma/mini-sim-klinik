@extends('layouts.app')

@section('title', 'Laporan Kunjungan')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
            <i class="fas fa-chart-line"></i>
        </div>
        <h3 class="page-title">Laporan Kunjungan</h3>
    </div>

    <div class="card card-medical mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.laporan.kunjungan') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Dari Tanggal</label>
                    <input type="date" name="dari" value="{{ $dari }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Sampai Tanggal</label>
                    <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-medical">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                    <a href="{{ route('admin.laporan.export.excel', ['dari' => $dari, 'sampai' => $sampai]) }}"
                       class="btn btn-outline-success">
                        <i class="fas fa-file-csv me-1"></i>Export
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card card-medical">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table align-middle">
                    <thead>
                        <tr>
                            <th>#</th><th>Tanggal</th><th>Pasien</th><th>Dokter</th>
                            <th>Keluhan Awal</th><th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kunjungans as $i => $k)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $k->tanggal?->format('d M Y') }}</td>
                                <td>{{ $k->pasien->nama ?? '-' }}</td>
                                <td>dr. {{ $k->dokter->name ?? '-' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($k->keluhan_awal, 50) }}</td>
                                <td class="text-center">
                                    <span class="badge" style="background:rgba(6,182,212,0.1);color:#0e7490;border:1px solid rgba(6,182,212,0.2);">{{ ucfirst($k->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada kunjungan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
