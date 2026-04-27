@extends('layouts.app')

@section('title', 'Reservasi Saya')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
                <i class="fas fa-book-medical"></i>
            </div>
            <h3 class="page-title">Reservasi Saya</h3>
        </div>
        <a href="{{ route('pasien.jadwal') }}" class="btn btn-medical">
            <i class="fas fa-plus me-1"></i>Reservasi Baru
        </a>
    </div>

    <div class="card card-medical">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>No. Antrian</th>
                            <th>Tanggal</th>
                            <th>Dokter</th>
                            <th>Poli</th>
                            <th>Layanan</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservasis as $i => $r)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    @if($r->no_antrian)
                                        <code style="font-size:.95rem;font-weight:700;color:var(--medical-dark-green)">{{ $r->no_antrian }}</code>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $r->tanggal_reservasi->format('d M Y') }}</td>
                                <td>dr. {{ $r->jadwal->dokter->name ?? '-' }}</td>
                                <td>
                                    @if($r->section)
                                        <span class="badge" style="background:rgba(16,185,129,0.1);color:#047857;border:1px solid rgba(16,185,129,0.2);">
                                            {{ $r->section->nama }}
                                        </span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($r->layanan === 'bpjs')
                                        <span class="badge bg-primary">BPJS</span>
                                    @else
                                        <span class="badge bg-success">UMUM</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $r->status_badge }}">{{ strtoupper($r->status_label) }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        @if($r->no_antrian)
                                            <a href="{{ route('pasien.reservasi.print', $r->id) }}" target="_blank"
                                               class="btn-action btn-action-print" title="Cetak Bukti Reservasi">
                                                <i class="fas fa-print"></i>
                                            </a>
                                        @endif
                                        @if(in_array($r->status, ['pending','dikonfirmasi']))
                                            <button class="btn-action btn-action-delete btn-confirm-delete"
                                                    data-url="{{ route('pasien.reservasi.cancel', $r->id) }}"
                                                    title="Batalkan Reservasi">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">Belum ada reservasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
