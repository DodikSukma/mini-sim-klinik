@extends('layouts.app')

@section('title', 'Riwayat Rekam Medis')

@section('content')
    <h3 class="page-title"><i class="fas fa-history me-2"></i>Riwayat Rekam Medis Saya</h3>

    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        Anda hanya dapat melihat riwayat rekam medis milik Anda sendiri (read-only).
    </div>

    <div class="card card-medical">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table align-middle">
                    <thead>
                        <tr>
                            <th>#</th><th>Tanggal</th><th>Dokter</th>
                            <th>Keluhan</th><th>Diagnosa</th><th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $i => $emr)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $emr->tanggal->format('d M Y') }}</td>
                                <td>dr. {{ $emr->dokter->name ?? '-' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($emr->keluhan, 40) }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($emr->diagnosa, 40) }}</td>
                                <td class="text-center">
                                    <a href="{{ route('pasien.riwayat.show', $emr->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-3">Belum ada riwayat kunjungan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
