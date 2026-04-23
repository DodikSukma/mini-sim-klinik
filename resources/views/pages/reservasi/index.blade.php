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
                            <th>#</th><th>Tanggal</th><th>Dokter</th><th>Jadwal Praktik</th>
                            <th>Catatan</th><th class="text-center">Status</th><th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservasis as $i => $r)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $r->tanggal_reservasi->format('d M Y') }}</td>
                                <td>dr. {{ $r->jadwal->dokter->name ?? '-' }}</td>
                                <td>{{ $r->jadwal->hari ?? '-' }}, {{ \Illuminate\Support\Str::substr($r->jadwal->jam_mulai ?? '', 0, 5) }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($r->catatan, 40) }}</td>
                                <td class="text-center">
                                    @php $badge = [
                                        'pending' => 'background:rgba(245,158,11,0.15);color:#92400e;border:1px solid rgba(245,158,11,0.3);',
                                        'dikonfirmasi' => 'background:rgba(59,130,246,0.1);color:#1d4ed8;border:1px solid rgba(59,130,246,0.2);',
                                        'selesai' => 'background:rgba(16,185,129,0.1);color:#047857;border:1px solid rgba(16,185,129,0.2);',
                                        'dibatalkan' => 'background:rgba(239,68,68,0.1);color:#dc2626;border:1px solid rgba(239,68,68,0.2);',
                                    ][$r->status] ?? 'background:rgba(107,114,128,0.1);color:#4b5563;'; @endphp
                                    <span class="badge" style="{{ $badge }}">{{ ucfirst($r->status) }}</span>
                                </td>
                                <td class="text-center">
                                    @if(in_array($r->status, ['pending','dikonfirmasi']))
                                        <button class="btn-action btn-action-delete btn-confirm-delete"
                                                data-url="{{ route('pasien.reservasi.cancel', $r->id) }}"
                                                title="Batalkan Reservasi">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada reservasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
