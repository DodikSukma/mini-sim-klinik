@extends('layouts.app')

@section('title', 'Dashboard Pasien')

@section('content')
    <div class="page-header">
        <div class="page-icon"><i class="fas fa-user-injured"></i></div>
        <div>
            <h3>Dashboard Pasien</h3>
            <p>Informasi profil dan riwayat reservasi klinik Anda</p>
        </div>
    </div>

    @if($pasien)
        <div class="card card-medical mb-4" style="border-left: 4px solid var(--medical-green);">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="rounded-3 d-flex justify-content-center align-items-center me-4 flex-shrink-0" style="width: 68px; height: 68px; background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green)); box-shadow: 0 6px 16px rgba(16,185,129,0.25);">
                    <i class="fas fa-user-circle fa-2x text-white"></i>
                </div>
                <div>
                    <h4 class="fw-bold text-dark mb-2">{{ $pasien->nama }}</h4>
                    <div class="d-flex flex-wrap align-items-center gap-3" style="font-size: 0.9rem;">
                        <span class="badge" style="background:rgba(16,185,129,0.1);color:var(--medical-dark-green);border:1px solid rgba(16,185,129,0.2);"><i class="fas fa-id-card me-1"></i> RM-{{ str_pad($pasien->id, 6, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-muted"><i class="fas fa-venus-mars me-1" style="color:var(--medical-green);"></i> {{ $pasien->jenis_kelamin }}</span>
                        @if($pasien->tanggal_lahir) <span class="text-muted"><i class="fas fa-birthday-cake me-1" style="color:var(--medical-green);"></i> {{ $pasien->umur }} tahun</span> @endif
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card card-medical mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 p-3" style="background:rgba(245,158,11,0.06);border-radius:var(--radius-sm);border:1px solid rgba(245,158,11,0.2);">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#f59e0b;color:#fff;">
                        <i class="fas fa-triangle-exclamation"></i>
                    </div>
                    <div style="color:#92400e;">
                        Profil pasien Anda belum lengkap. Silakan hubungi admin pendaftaran untuk melengkapi data Anda agar dapat melakukan reservasi.
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(16,185,129,0.1);color:var(--medical-green);"><i class="fas fa-notes-medical"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['total_kunjungan'] }}</div>
                        <div class="stat-label mt-1">Total Kunjungan</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(245,158,11,0.1);color:#f59e0b;"><i class="fas fa-clock"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['reservasi_aktif'] }}</div>
                        <div class="stat-label mt-1">Reservasi Aktif</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(59,130,246,0.1);color:#3b82f6;"><i class="fas fa-check-circle"></i></div>
                    <div>
                        <div class="stat-value">{{ $stats['reservasi_selesai'] }}</div>
                        <div class="stat-label mt-1">Reservasi Selesai</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-medical">
        <div class="card-header">
            <i class="fas fa-calendar-alt me-2" style="color:var(--medical-green);"></i>Riwayat Reservasi Terbaru
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal Reservasi</th>
                            <th>Dokter</th>
                            <th>Jadwal Praktik</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservasiTerbaru as $r)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-calendar-day me-2" style="color:var(--medical-green);"></i>
                                        <strong>{{ $r->tanggal_reservasi->format('d M Y') }}</strong>
                                    </div>
                                </td>
                                <td>dr. {{ $r->jadwal->dokter->name ?? '-' }}</td>
                                <td><span class="text-muted">{{ $r->jadwal->hari ?? '-' }}, {{ \Illuminate\Support\Str::substr($r->jadwal->jam_mulai ?? '', 0, 5) }}</span></td>
                                <td class="text-center">
                                    @php $badge = [
                                        'pending' => 'background:rgba(245,158,11,0.15);color:#92400e;border:1px solid rgba(245,158,11,0.3);',
                                        'dikonfirmasi' => 'background:rgba(59,130,246,0.1);color:#1d4ed8;border:1px solid rgba(59,130,246,0.2);',
                                        'selesai' => 'background:rgba(16,185,129,0.1);color:#047857;border:1px solid rgba(16,185,129,0.2);',
                                        'dibatalkan' => 'background:rgba(239,68,68,0.1);color:#dc2626;border:1px solid rgba(239,68,68,0.2);',
                                    ][$r->status] ?? 'background:rgba(107,114,128,0.1);color:#4b5563;'; @endphp
                                    <span class="badge" style="{{ $badge }}">{{ ucfirst($r->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4"><i class="fas fa-calendar-times me-2"></i>Belum ada reservasi tercatat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                <a href="{{ route('pasien.jadwal') }}" class="btn btn-medical">
                    <i class="fas fa-calendar-plus me-1"></i>Buat Reservasi Baru
                </a>
            </div>
        </div>
    </div>
@endsection
