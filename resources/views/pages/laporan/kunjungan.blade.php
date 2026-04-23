@extends('layouts.app')

@section('title', 'Laporan Kunjungan')

@section('content')
    <h3 class="page-title"><i class="fas fa-chart-line me-2"></i>Laporan Kunjungan</h3>

    <div class="card card-medical mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.laporan.kunjungan') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Dari Tanggal</label>
                    <input type="date" name="dari" value="{{ $dari }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Sampai Tanggal</label>
                    <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
                </div>
                <div class="col-md-4">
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
                                    <span class="badge bg-info text-dark">{{ ucfirst($k->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada kunjungan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
