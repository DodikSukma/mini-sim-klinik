@extends('layouts.app')

@section('title', 'Registrasi Pasien')

@push('styles')
<style>
    /* Styling mirip screenshot referensi: tabel registrasi pasien */
    .filter-bar {
        background: #fff;
        padding: 16px 20px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
    .btn-emr {
        font-weight: 600;
        color: var(--medical-dark-green);
        border: 1px solid var(--medical-light-green);
        padding: 6px 18px;
        border-radius: 6px;
        background: var(--medical-light-green);
        transition: all .2s ease;
    }
    .btn-emr:hover {
        background: var(--medical-green);
        color: #fff;
    }
    .badge-kamar {
        background: #6b7280;
        color: #fff;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 600;
    }
    .status-belum { background: #ef4444; color: #fff; padding: 4px 12px; border-radius: 4px; font-size: 11px; font-weight: 700; }
    .status-sudah { background: #06b6d4; color: #fff; padding: 4px 12px; border-radius: 4px; font-size: 11px; font-weight: 700; }
</style>
@endpush

@section('content')
    <h3 class="page-title"><i class="fas fa-users me-2"></i>Daftar Pasien</h3>

    {{-- Filter bar --}}
    <div class="filter-bar">
        <form method="GET" action="{{ route('dokter.pasien.index') }}" class="row g-3 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control" placeholder="Cari nama pasien / no. telp...">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-medical w-100">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
            </div>
            @if(request('search'))
                <div class="col-md-2">
                    <a href="{{ route('dokter.pasien.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-times me-1"></i> Reset
                    </a>
                </div>
            @endif
        </form>
    </div>

    {{-- Tabel pasien --}}
    <div class="card card-medical">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table align-middle">
                    <thead>
                        <tr>
                            <th class="text-center">Action</th>
                            <th>NRM</th>
                            <th>Nama Pasien</th>
                            <th>Jenis Kelamin</th>
                            <th>Tanggal Lahir</th>
                            <th>No. Telp</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pasiens as $p)
                            <tr>
                                <td class="text-center">
                                    <a href="{{ route('dokter.pasien.dashboard', $p->id) }}" class="btn-emr">
                                        <i class="fas fa-notes-medical me-1"></i>EMR
                                    </a>
                                </td>
                                <td>
                                    <code class="text-primary">{{ str_pad($p->id, 6, '0', STR_PAD_LEFT) }}</code>
                                </td>
                                <td><strong>{{ strtoupper($p->nama) }}</strong></td>
                                <td>
                                    @if($p->jenis_kelamin === 'Laki-laki')
                                        <i class="fas fa-mars text-primary"></i> L
                                    @else
                                        <i class="fas fa-venus text-danger"></i> P
                                    @endif
                                </td>
                                <td>{{ $p->tanggal_lahir ? \Carbon\Carbon::parse($p->tanggal_lahir)->format('d/m/Y') : '-' }}</td>
                                <td>{{ $p->no_telp ?? '-' }}</td>
                                <td class="text-center">
                                    @if($p->user_id)
                                        <span class="status-sudah">TERDAFTAR</span>
                                    @else
                                        <span class="status-belum">WALK-IN</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block text-muted"></i>
                                    Belum ada data pasien.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($pasiens->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted">
                        Menampilkan {{ $pasiens->firstItem() }} - {{ $pasiens->lastItem() }} dari {{ $pasiens->total() }} pasien
                    </small>
                    {{ $pasiens->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
