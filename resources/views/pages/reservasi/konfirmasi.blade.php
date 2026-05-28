@extends('layouts.app')

@section('title', 'Nomor Antrian - ' . $reservasi->no_antrian)

@section('content')
    {{-- Halaman setelah pilih reservasi: tampilkan no antrian + tombol konfirmasi --}}
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="card card-medical">
                {{-- Header card --}}
                <div class="card-header" style="background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green)); color: #fff; border-radius: var(--radius-md) var(--radius-md) 0 0;">
                    <h4 class="mb-0">
                        <i class="fas fa-ticket me-2"></i>Nomor Antrian
                    </h4>
                </div>

                <div class="card-body text-center" style="padding: 32px 24px;">
                    {{-- BIG NO ANTRIAN BOX --}}
                    <div class="antrian-box">
                        <div class="antrian-no">{{ $reservasi->no_antrian }}</div>
                    </div>

                    <hr class="my-4">

                    {{-- Detail reservasi --}}
                    <div class="detail-list text-start">
                        <div class="detail-row">
                            <span class="label">Nama Pasien</span>
                            <span class="value">: {{ $reservasi->pasien->nama }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="label">Dokter</span>
                            <span class="value">: dr. {{ $reservasi->jadwal->dokter->name ?? '-' }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="label">Poli</span>
                            <span class="value">: {{ $reservasi->section->nama ?? '-' }}</span>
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
                            <span class="label">Jadwal</span>
                            <span class="value">: {{ $reservasi->tanggal_reservasi->translatedFormat('l, d F Y') }}<br>
                                <span class="text-muted small ms-3">{{ \Illuminate\Support\Str::substr($reservasi->jadwal->jam_mulai, 0, 5) }}</span>
                            </span>
                        </div>
                        @if($reservasi->catatan)
                            <div class="detail-row">
                                <span class="label">Catatan</span>
                                <span class="value">: {{ $reservasi->catatan }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Notice --}}
                    <div class="alert alert-light border mt-4 text-start small">
                        <strong><i class="fas fa-info-circle text-warning me-1"></i>Catatan:</strong><br>
                        Harap datang 15 menit sebelum jadwal untuk proses pendaftaran.
                        Pembatalan dapat dilakukan sampai 1 jam sebelum jadwal.
                    </div>

                    {{-- Action buttons --}}
                    <form action="{{ route('pasien.reservasi.confirm', $reservasi->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-medical w-100 py-2 mb-2">
                            <i class="fas fa-check me-1"></i>Konfirmasi Reservasi
                        </button>
                    </form>

                    <a href="{{ route('pasien.jadwal') }}" class="btn btn-light border w-100 py-2">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('styles')
<style>
    .antrian-box {
        background: linear-gradient(135deg, rgba(209,250,229,0.6), rgba(167,243,208,0.4));
        border: 2px dashed var(--medical-green);
        border-radius: var(--radius-md);
        padding: 28px 16px;
        margin: 0 auto;
    }
    .antrian-no {
        font-size: 4rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        color: var(--medical-dark-green);
        line-height: 1;
        font-family: 'Inter', sans-serif;
    }
    .detail-list .detail-row {
        display: flex;
        padding: 6px 0;
        font-size: .92rem;
    }
    .detail-list .detail-row .label {
        flex: 0 0 130px;
        color: #6b7280;
        font-weight: 500;
    }
    .detail-list .detail-row .value {
        flex: 1;
        color: #1f2937;
    }
</style>
@endpush
