@extends('layouts.app')

@section('title', 'Antrian Resep (Apoteker)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="page-title"><i class="fas fa-prescription-bottle text-success me-2"></i>Antrian Resep</h3>
    </div>

    <div class="card card-medical">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table align-middle border-0">
                    <thead>
                        <tr>
                            <th>#</th><th>Tanggal</th><th>Pasien</th><th>Dokter</th>
                            <th>Item Resep</th><th class="text-center">Status</th><th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reseps as $i => $resep)
                            @php
                                $emr = $resep->rekamMedis;
                                $items = $emr?->resepItems ?? collect();
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $resep->created_at->format('d M Y H:i') }}</td>
                                <td><strong>{{ $emr?->pasien->nama ?? '-' }}</strong></td>
                                <td>dr. {{ $emr?->dokter->name ?? '-' }}</td>
                                <td>
                                    @forelse($items as $it)
                                        <div class="small">• {{ $it->obat->nama_obat ?? '-' }} ({{ $it->jumlah }}) — {{ $it->aturan }}</div>
                                    @empty
                                        <em class="text-muted">-</em>
                                    @endforelse
                                </td>
                                <td class="text-center">
                                    @php $badge = [
                                        'baru' => 'danger',
                                        'diproses' => 'primary',
                                        'siap' => 'warning text-dark',
                                        'diserahkan' => 'success',
                                    ][$resep->status] ?? 'secondary'; @endphp
                                    <span class="badge bg-{{ $badge }}">{{ ucfirst($resep->status) }}</span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-light text-primary border-0 btn-update-status"
                                            data-id="{{ $resep->id }}"
                                            data-status="{{ $resep->status }}">
                                        <i class="fas fa-edit"></i> Update
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-3">Belum ada resep masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalUpdateStatus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formUpdateStatus" method="POST" class="ajax-form">
                    @csrf
                    <div class="modal-header align-items-center">
                        <h5 class="modal-title"><i class="fas fa-edit text-success me-2"></i>Update Status Resep</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status Baru</label>
                            <select name="status" id="statusSelect" class="form-select" required>
                                <option value="baru">Baru</option>
                                <option value="diproses">Sedang Diproses</option>
                                <option value="siap">Siap Diserahkan</option>
                                <option value="diserahkan">Sudah Diserahkan (stok akan dipotong)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Catatan Apoteker</label>
                            <textarea name="catatan_apoteker" rows="3" class="form-control"
                                placeholder="Catatan opsional..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-medical">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).on('click', '.btn-update-status', function () {
        const id     = $(this).data('id');
        const status = $(this).data('status');
        $('#statusSelect').val(status);
        $('#formUpdateStatus').attr('action', '{{ url("apoteker/resep") }}/' + id + '/status');
        new bootstrap.Modal(document.getElementById('modalUpdateStatus')).show();
    });
</script>
@endpush
