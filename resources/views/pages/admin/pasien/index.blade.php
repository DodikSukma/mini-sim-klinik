@extends('layouts.app')

@section('title', 'Master Data Pasien')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
            <i class="fas fa-user-injured"></i>
        </div>
        <h3 class="page-title">Master Data Pasien</h3>
    </div>

    {{-- Filter pencarian --}}
    <div class="card card-medical mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.pasien.index') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-bold">Cari Pasien</label>
                    <input type="text" name="search" value="{{ $search }}"
                           class="form-control" placeholder="Nama atau nomor telepon...">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-medical">
                        <i class="fas fa-search me-1"></i>Cari
                    </button>
                    @if($search)
                        <a href="{{ route('admin.pasien.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>Reset
                        </a>
                    @endif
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
                            <th>#</th>
                            <th>NRM</th>
                            <th>Nama Pasien</th>
                            <th>JK</th>
                            <th>Tanggal Lahir</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pasiens as $i => $p)
                            <tr>
                                <td>{{ $pasiens->firstItem() + $i }}</td>
                                <td>
                                    <code style="color:var(--medical-dark-green);font-weight:600;">
                                        {{ str_pad($p->id, 6, '0', STR_PAD_LEFT) }}
                                    </code>
                                </td>
                                <td><strong>{{ strtoupper($p->nama) }}</strong></td>
                                <td>
                                    @if($p->jenis_kelamin === 'Laki-laki')
                                        <i class="fas fa-mars text-primary"></i> L
                                    @else
                                        <i class="fas fa-venus text-danger"></i> P
                                    @endif
                                </td>
                                <td>
                                    {{ $p->tanggal_lahir
                                        ? $p->tanggal_lahir->format('d/m/Y') . ' (' . $p->umur . ' thn)'
                                        : '-' }}
                                </td>
                                <td>{{ $p->no_telp ?? '-' }}</td>
                                <td>
                                    <span style="font-size:.85rem;">
                                        {{ \Illuminate\Support\Str::limit($p->alamat ?? '-', 40) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($p->user_id)
                                        <span class="badge" style="background:rgba(6,182,212,0.1);color:#0e7490;border:1px solid rgba(6,182,212,0.2);">TERDAFTAR</span>
                                    @else
                                        <span class="badge" style="background:rgba(239,68,68,0.1);color:#dc2626;border:1px solid rgba(239,68,68,0.2);">WALK-IN</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    Tidak ada data pasien.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pasiens->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted">
                        Menampilkan {{ $pasiens->firstItem() }} - {{ $pasiens->lastItem() }}
                        dari {{ $pasiens->total() }} pasien
                    </small>
                    {{ $pasiens->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
