@extends('layouts.app')

@section('title', 'Antrian Resep (Apoteker)')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
            <i class="fas fa-prescription-bottle"></i>
        </div>
        <h3 class="page-title">Antrian Resep</h3>
    </div>

    <div class="card card-medical">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table align-middle">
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
                                        'baru' => 'background:rgba(239,68,68,0.1);color:#dc2626;border:1px solid rgba(239,68,68,0.2);',
                                        'diproses' => 'background:rgba(59,130,246,0.1);color:#1d4ed8;border:1px solid rgba(59,130,246,0.2);',
                                        'siap' => 'background:rgba(245,158,11,0.15);color:#92400e;border:1px solid rgba(245,158,11,0.3);',
                                        'diserahkan' => 'background:rgba(16,185,129,0.1);color:#047857;border:1px solid rgba(16,185,129,0.2);',
                                    ][$resep->status] ?? 'background:rgba(107,114,128,0.1);color:#4b5563;'; @endphp
                                    <span class="badge" style="{{ $badge }}">{{ ucfirst($resep->status) }}</span>
                                </td>
                                <td class="text-center">
                                    <button class="btn-action btn-action-edit btn-update-status"
                                            data-id="{{ $resep->id }}"
                                            data-status="{{ $resep->status }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada resep masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @push('modals')
    <div class="modal fade" id="modalUpdateStatus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formUpdateStatus" method="POST" class="ajax-form">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-edit me-2" style="color:var(--medical-green);"></i>Update Status Resep</h5>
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
    @endpush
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
