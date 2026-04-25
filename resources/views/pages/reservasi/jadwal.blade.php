@extends('layouts.app')

@section('title', 'Jadwal Dokter')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
            <i class="fas fa-calendar"></i>
        </div>
        <h3 class="page-title">Jadwal Dokter</h3>
    </div>

    <div class="card card-medical">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table align-middle">
                    <thead>
                        <tr>
                            <th>#</th><th>Dokter</th><th>Hari</th>
                            <th>Jam</th><th class="text-center">Kuota</th><th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwals as $i => $j)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>dr. {{ $j->dokter->name ?? '-' }}</td>
                                <td><strong>{{ $j->hari }}</strong></td>
                                <td>{{ \Illuminate\Support\Str::substr($j->jam_mulai, 0, 5) }} - {{ \Illuminate\Support\Str::substr($j->jam_selesai, 0, 5) }}</td>
                                <td class="text-center">{{ $j->kuota }}</td>
                                <td class="text-center">
                                    <button class="btn btn-medical btn-sm btn-book"
                                            data-jadwal="{{ $j->id }}"
                                            data-dokter="{{ $j->dokter->name ?? '-' }}"
                                            data-hari="{{ $j->hari }}">
                                        <i class="fas fa-calendar-plus me-1"></i>Reservasi
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada jadwal dokter aktif.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@push('modals')
    <div class="modal fade" id="modalBook" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('pasien.reservasi.store') }}" method="POST" class="ajax-form">
                    @csrf
                    <input type="hidden" name="jadwal_id" id="bookJadwalId">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-calendar-plus me-2" style="color:var(--medical-green);"></i>Buat Reservasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="p-3 mb-3 rounded-3" style="background:rgba(6,182,212,0.06);border:1px solid rgba(6,182,212,0.15);">
                            <small class="d-block text-muted">Dokter: <strong id="bookDokter" class="text-dark">-</strong></small>
                            <small class="d-block text-muted">Hari Praktik: <strong id="bookHari" class="text-dark">-</strong></small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Reservasi</label>
                            <input type="date" name="tanggal_reservasi" min="{{ date('Y-m-d') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Catatan / Keluhan Awal</label>
                            <textarea name="catatan" rows="3" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-medical">Konfirmasi Reservasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endpush
@endsection

@push('scripts')
<script>
    $(document).on('click', '.btn-book', function () {
        $('#bookJadwalId').val($(this).data('jadwal'));
        $('#bookDokter').text('dr. ' + $(this).data('dokter'));
        $('#bookHari').text($(this).data('hari'));
        new bootstrap.Modal(document.getElementById('modalBook')).show();
    });
</script>
@endpush
