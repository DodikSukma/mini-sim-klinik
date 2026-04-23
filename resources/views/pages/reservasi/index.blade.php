@extends('layouts.app')

@section('title', 'Reservasi Saya')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="page-title"><i class="fas fa-book-medical me-2"></i>Reservasi Saya</h3>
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
                                <td>{{ $r->jadwal->hari ?? '-' }},
                                    {{ \Illuminate\Support\Str::substr($r->jadwal->jam_mulai ?? '', 0, 5) }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($r->catatan, 40) }}</td>
                                <td class="text-center">
                                    @php $badge = [
                                        'pending' => 'warning text-dark',
                                        'dikonfirmasi' => 'primary',
                                        'selesai' => 'success',
                                        'dibatalkan' => 'danger',
                                    ][$r->status] ?? 'secondary'; @endphp
                                    <span class="badge bg-{{ $badge }}">{{ ucfirst($r->status) }}</span>
                                </td>
                                <td class="text-center">
                                    @if(in_array($r->status, ['pending','dikonfirmasi']))
                                        <button class="btn btn-sm btn-outline-danger btn-confirm-delete"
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
                            <tr><td colspan="7" class="text-center text-muted py-3">Belum ada reservasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
