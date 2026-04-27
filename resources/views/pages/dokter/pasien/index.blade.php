@extends('layouts.app')

@section('title', 'Registrasi Pasien')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    .filter-bar {
        background: rgba(255,255,255,0.85);
        backdrop-filter: blur(10px);
        padding: 16px 20px;
        border-radius: var(--radius-md);
        border: 1px solid rgba(16,185,129,0.08);
        box-shadow: var(--shadow-sm);
        margin-bottom: 20px;
    }
    .btn-emr {
        font-weight: 600;
        color: #fff;
        border: none;
        padding: 6px 18px;
        border-radius: 8px;
        background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green));
        transition: all .2s ease;
        font-size: 0.85rem;
        box-shadow: 0 2px 8px rgba(16,185,129,0.2);
        text-decoration: none;
    }
    .btn-emr:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(16,185,129,0.3);
        color: #fff;
    }
    .status-belum {
        background: rgba(239,68,68,0.1);
        color: #dc2626;
        border: 1px solid rgba(239,68,68,0.2);
        padding: 4px 12px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    .status-sudah {
        background: rgba(6,182,212,0.1);
        color: #0e7490;
        border: 1px solid rgba(6,182,212,0.2);
        padding: 4px 12px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    .section-banner {
        background: linear-gradient(135deg, rgba(16,185,129,.08), rgba(4,120,87,.06));
        border: 1px solid rgba(16,185,129,.15);
        padding: 12px 16px;
        border-radius: var(--radius-sm);
        margin-bottom: 16px;
    }
</style>
@endpush

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
            <i class="fas fa-users"></i>
        </div>
        <h3 class="page-title">Daftar Pasien</h3>
    </div>

    {{-- Banner: section aktif --}}
    @if($sectionAktif)
        <div class="section-banner d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-clinic-medical me-1" style="color:var(--medical-dark-green)"></i>
                Filter aktif: <strong>{{ $sectionAktif->nama }}</strong>
                <small class="text-muted">— hanya pasien dengan reservasi aktif di poli ini.</small>
            </div>
            <a href="{{ route('dokter.pasien.index') }}" class="btn btn-sm btn-light border">
                <i class="fas fa-times me-1"></i>Hapus Filter
            </a>
        </div>
    @endif

    {{-- Filter bar --}}
    <div class="filter-bar">
        <form method="GET" action="{{ route('dokter.pasien.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold mb-1">Cari Pasien</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control" placeholder="Nama / no. telp...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold mb-1">Filter Poli</label>
                <select name="section_id" id="filterSection" class="form-select">
                    <option value="">Semua poli</option>
                    @foreach($sections as $s)
                        <option value="{{ $s->id }}" @selected(($sectionAktif->id ?? null) == $s->id)>{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-medical w-100">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
            </div>
            @if(request('search') || request('section_id'))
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
                            <th>Antrian</th>
                            <th>NRM</th>
                            <th>Nama Pasien</th>
                            <th>JK</th>
                            <th>Tanggal Lahir</th>
                            <th>No. Telp</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pasiens as $p)
                            @php $resHariIni = $reservasiHariIni[$p->id] ?? null; @endphp
                            <tr>
                                <td class="text-center">
                                    <a href="{{ route('dokter.pasien.dashboard', $p->id) }}" class="btn-emr">
                                        <i class="fas fa-notes-medical me-1"></i>EMR
                                    </a>
                                </td>
                                <td>
                                    @if($resHariIni)
                                        <code style="font-weight:700;color:var(--medical-dark-green)">{{ $resHariIni->no_antrian }}</code>
                                        @if($resHariIni->layanan === 'bpjs')
                                            <br><small class="badge bg-primary">BPJS</small>
                                        @else
                                            <br><small class="badge bg-success">UMUM</small>
                                        @endif
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td>
                                    <code style="color:var(--medical-dark-green);font-weight:600;">{{ str_pad($p->id, 6, '0', STR_PAD_LEFT) }}</code>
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
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block text-muted"></i>
                                    Tidak ada pasien sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(function () {
        $('#filterSection').select2({
            theme: 'bootstrap-5',
            placeholder: 'Semua poli',
            allowClear: true,
        }).on('change', function () {
            // Auto-submit form saat ganti poli
            $(this).closest('form').submit();
        });
    });
</script>
@endpush
