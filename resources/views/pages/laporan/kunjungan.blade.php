@extends('layouts.app')

@section('title', 'Laporan Kunjungan')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
            <i class="fas fa-chart-line"></i>
        </div>
        <h3 class="page-title">Laporan Kunjungan</h3>
    </div>

    {{-- Filter bar --}}
    <div class="card card-medical mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.laporan.kunjungan') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Dari Tanggal</label>
                    <input type="date" name="dari" value="{{ $dari }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Sampai Tanggal</label>
                    <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Filter Poli</label>
                    <select name="section_id" class="form-select">
                        <option value="">— Semua Poli —</option>
                        @foreach($sections as $s)
                            <option value="{{ $s->id }}" @selected($sectionId == $s->id)>{{ $s->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-medical">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                    <a href="{{ route('admin.laporan.export.excel', [
                            'dari'       => $dari,
                            'sampai'     => $sampai,
                            'section_id' => $sectionId,
                        ]) }}"
                       class="btn btn-outline-success">
                        <i class="fas fa-file-csv me-1"></i>Export
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Data table --}}
    <div class="card card-medical">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tanggal</th>
                            <th>No. Antrian</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Poli</th>
                            <th>Layanan</th>
                            <th>Catatan / Keluhan</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kunjungans as $i => $k)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $k->tanggal_reservasi?->format('d M Y') }}</td>
                                <td>
                                    @if($k->no_antrian)
                                        <code style="font-weight:700;color:var(--medical-dark-green);">
                                            {{ $k->no_antrian }}
                                        </code>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ $k->pasien?->nama ?? '-' }}</td>
                                <td>dr. {{ $k->jadwal?->dokter?->name ?? '-' }}</td>
                                <td>
                                    @if($k->section)
                                        <span class="badge"
                                              style="background:rgba(16,185,129,0.1);color:#047857;border:1px solid rgba(16,185,129,0.2);">
                                            <i class="fas fa-clinic-medical me-1"></i>{{ $k->section->nama }}
                                        </span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($k->layanan === 'bpjs')
                                        <span class="badge bg-primary">BPJS</span>
                                        @if($k->no_bpjs)
                                            <br>
                                            <code style="font-size:.72rem;color:#1d4ed8;letter-spacing:.04em;">
                                                {{ $k->no_bpjs }}
                                            </code>
                                        @endif
                                    @else
                                        <span class="badge bg-success">UMUM</span>
                                    @endif
                                </td>
                                <td>
                                    <span style="font-size:.85rem;">
                                        {{ \Illuminate\Support\Str::limit($k->catatan ?? '—', 50) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $k->status_badge }}">
                                        {{ strtoupper($k->status_label) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Tidak ada kunjungan pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
