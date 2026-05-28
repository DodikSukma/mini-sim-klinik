@extends('layouts.app')

@section('title', 'Reservasi Berhasil - ' . $reservasi->no_antrian)

@section('content')
    {{-- Halaman setelah konfirmasi: success + tombol cetak --}}
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="card card-medical">
                <div class="card-header" style="background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green)); color: #fff; border-radius: var(--radius-md) var(--radius-md) 0 0;">
                    <h4 class="mb-0">
                        <i class="fas fa-clipboard-check me-2"></i>Konfirmasi Reservasi
                    </h4>
                </div>

                <div class="card-body text-center" style="padding: 32px 24px;">
                    {{-- Success icon --}}
                    <div class="success-icon-wrap">
                        <div class="success-icon">
                            <i class="fas fa-check"></i>
                        </div>
                    </div>

                    <h4 class="mt-3 mb-4" style="color: var(--medical-dark-green); font-weight: 700;">
                        Reservasi Anda Berhasil!
                    </h4>

                    {{-- Detail box --}}
                    <div class="success-detail text-start">
                        <div class="detail-row">
                            <span class="label">Nama Pasien</span>
                            <span class="value">: {{ $reservasi->pasien->nama }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="label">Nomor Antrian</span>
                            <span class="value">: <strong>{{ $reservasi->no_antrian }}</strong></span>
                        </div>
                        <div class="detail-row">
                            <span class="label">Dokter</span>
                            <span class="value">: dr. {{ $reservasi->jadwal->dokter->name ?? '-' }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="label">Jadwal</span>
                            <span class="value">: {{ $reservasi->tanggal_reservasi->translatedFormat('l, d F Y') }}
                                <br><span class="text-muted small ms-3">{{ \Illuminate\Support\Str::substr($reservasi->jadwal->jam_mulai, 0, 5) }}</span>
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="label">Layanan</span>
                            <span class="value">: <strong>{{ strtoupper($reservasi->layanan) }}</strong></span>
                        </div>
                        @if($reservasi->layanan === 'bpjs' && $reservasi->no_bpjs)
                            <div class="detail-row">
                                <span class="label">No. BPJS</span>
                                <span class="value">:
                                    <code style="font-size:.95rem;font-weight:700;color:#1d4ed8;letter-spacing:.08em;">
                                        {{ $reservasi->no_bpjs }}
                                    </code>
                                </span>
                            </div>
                        @endif
                        <div class="detail-row">
                            <span class="label">Poli</span>
                            <span class="value">: {{ $reservasi->section->nama ?? '-' }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="label">Status</span>
                            <span class="value">: <span class="badge bg-{{ $reservasi->status_badge }}">{{ strtoupper($reservasi->status_label) }}</span></span>
                        </div>
                    </div>

                    <p class="text-muted mt-4 mb-3">
                        Reservasi Anda telah berhasil dibuat.<br>
                        Silakan datang sesuai jadwal yang telah dipilih.<br>
                        <strong>Terima Kasih</strong>
                    </p>

                    {{-- Cetak button --}}
                    <a href="{{ route('pasien.reservasi.print', $reservasi->id) }}" target="_blank"
                       class="btn btn-medical w-100 py-2 mb-2">
                        <i class="fas fa-print me-1"></i>Cetak
                    </a>

                    <a href="{{ route('pasien.reservasi.index') }}" class="btn btn-light border w-100 py-2">
                        <i class="fas fa-list me-1"></i>Lihat Daftar Reservasi
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('styles')
<style>
    .success-icon-wrap { display: flex; justify-content: center; }
    .success-icon {
        width: 84px; height: 84px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green));
        color: #fff;
        font-size: 2.4rem;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 18px rgba(16,185,129,.35);
    }
    .success-detail .detail-row {
        display: flex;
        padding: 5px 0;
        font-size: .92rem;
    }
    .success-detail .detail-row .label {
        flex: 0 0 130px;
        color: #6b7280;
        font-weight: 500;
    }
    .success-detail .detail-row .value {
        flex: 1;
        color: #1f2937;
    }
</style>
@endpush
