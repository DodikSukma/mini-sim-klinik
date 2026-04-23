@extends('layouts.app')

@section('title', 'Dashboard Pasien')

@section('content')
    <div class="d-flex align-items-center mb-4">
        <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 50px; height: 50px;">
            <i class="fas fa-user-injured fa-lg"></i>
        </div>
        <div>
            <h3 class="mb-0 fw-bold" style="color: var(--medical-dark-green);">Dashboard Pasien</h3>
            <p class="text-muted mb-0">Informasi profil dan riwayat reservasi klinik Anda</p>
        </div>
    </div>

    @if($pasien)
        <div class="card card-medical mb-4 border-start border-success border-5">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex justify-content-center align-items-center me-4 flex-shrink-0" id="profile-icon" style="width: 70px; height: 70px;">
                    <i class="fas fa-user-circle fa-3x"></i>
                </div>
                <div>
                    <h4 class="fw-bold text-dark mb-2">{{ $pasien->nama }}</h4>
                    <div class="text-muted d-flex flex-wrap align-items-center gap-3" style="font-size: 0.95rem;">
                        <span class="badge bg-light text-dark border border-secondary px-2 py-1"><i class="fas fa-id-card me-1 text-success"></i> RM-{{ str_pad($pasien->id, 6, '0', STR_PAD_LEFT) }}</span>
                        <span><i class="fas fa-venus-mars me-1 text-success"></i> {{ $pasien->jenis_kelamin }}</span>
                        @if($pasien->tanggal_lahir) <span><i class="fas fa-birthday-cake me-1 text-success"></i> {{ $pasien->umur }} tahun</span> @endif
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center mb-4 p-4" style="border-radius: 16px; background-color: #fffbeb;">
            <div class="bg-warning text-white rounded-circle d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 40px; height: 40px; flex-shrink: 0;">
                <i class="fas fa-triangle-exclamation fa-lg"></i>
            </div>
            <div class="text-dark">
                Profil pasien Anda belum lengkap. Silakan hubungi admin pendaftaran untuk melengkapi data Anda agar dapat melakukan reservasi.
            </div>
        </div>
    @endif

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-notes-medical fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['total_kunjungan'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Total Kunjungan</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['reservasi_aktif'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Reservasi Aktif</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-medical h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $stats['reservasi_selesai'] }}</h3>
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">Reservasi Selesai</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-medical mt-4">
        <div class="card-header border-bottom-0 pb-0 bg-transparent mt-3 ms-2">
            <h5 class="fw-bold mb-0" style="color: var(--medical-dark-green);"><i class="fas fa-calendar-alt text-success me-2"></i>Riwayat Reservasi Terbaru</h5>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="table-light">
                        <tr>
                            <th class="bg-white text-muted">Tanggal Reservasi</th>
                            <th class="bg-white text-muted">Dokter</th>
                            <th class="bg-white text-muted">Jadwal Praktik</th>
                            <th class="bg-white text-muted text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservasiTerbaru as $r)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-calendar-day text-success me-2"></i>
                                        <strong class="text-dark">{{ $r->tanggal_reservasi->format('d M Y') }}</strong>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle d-flex justify-content-center align-items-center me-2 border" style="width: 32px; height: 32px;">
                                            <i class="fas fa-user-md text-secondary" style="font-size: 0.85rem;"></i>
                                        </div>
                                        dr. {{ $r->jadwal->dokter->name ?? '-' }}
                                    </div>
                                </td>
                                <td><span class="text-muted">{{ $r->jadwal->hari ?? '-' }}, {{ \Illuminate\Support\Str::substr($r->jadwal->jam_mulai ?? '', 0, 5) }}</span></td>
                                <td class="text-center">
                                    @php $badge = [
                                        'pending' => 'warning bg-opacity-25 border-warning text-dark',
                                        'dikonfirmasi' => 'primary bg-opacity-10 border-primary text-primary',
                                        'selesai' => 'success bg-opacity-10 border-success text-success',
                                        'dibatalkan' => 'danger bg-opacity-10 border-danger text-danger',
                                    ][$r->status] ?? 'secondary bg-opacity-10 text-secondary border-secondary'; @endphp
                                    <span class="badge bg-{{ $badge }} border px-3 py-2" style="font-size: 0.8rem;">{{ ucfirst($r->status) }}</span>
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
