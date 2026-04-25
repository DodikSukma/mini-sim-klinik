@extends('layouts.app')

@section('title', 'Master Data Obat')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
                <i class="fas fa-pills"></i>
            </div>
            <h3 class="page-title">Master Data Obat</h3>
        </div>
        <button type="button" class="btn btn-medical" data-bs-toggle="modal" data-bs-target="#modalObat">
            <i class="fas fa-plus me-1"></i> Tambah Obat
        </button>
    </div>

    <div class="card card-medical">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table align-middle">
                    <thead>
                        <tr>
                            <th>#</th><th>Nama Obat</th><th>Jenis</th><th>Satuan</th>
                            <th class="text-center">Stok</th><th class="text-end">Harga</th>
                            <th>Dosis</th><th class="text-center" style="width:100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($obats as $index => $obat)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $obat->nama_obat }}</strong></td>
                                <td><span class="badge" style="background:rgba(16,185,129,0.1);color:#047857;border:1px solid rgba(16,185,129,0.2);">{{ ucfirst($obat->jenis) }}</span></td>
                                <td>{{ $obat->satuan }}</td>
                                <td class="text-center">
                                    @if($obat->stok > 10)
                                        <span class="badge" style="background:rgba(59,130,246,0.1);color:#1d4ed8;border:1px solid rgba(59,130,246,0.2);">{{ $obat->stok }}</span>
                                    @elseif($obat->stok > 0)
                                        <span class="badge" style="background:rgba(245,158,11,0.15);color:#92400e;border:1px solid rgba(245,158,11,0.3);">{{ $obat->stok }} (Rendah)</span>
                                    @else
                                        <span class="badge" style="background:rgba(239,68,68,0.1);color:#dc2626;border:1px solid rgba(239,68,68,0.2);">Habis</span>
                                    @endif
                                </td>
                                <td class="text-end">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                                <td>{{ $obat->dosis ?? '-' }}</td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <button class="btn-action btn-action-edit btn-edit-obat"
                                                data-id="{{ $obat->id }}" data-nama="{{ $obat->nama_obat }}"
                                                data-jenis="{{ $obat->jenis }}" data-satuan="{{ $obat->satuan }}"
                                                data-stok="{{ $obat->stok }}" data-harga="{{ $obat->harga }}"
                                                data-dosis="{{ $obat->dosis }}" data-keterangan="{{ $obat->keterangan }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-action btn-action-delete btn-confirm-delete"
                                                data-url="{{ route('apoteker.obat.destroy', $obat->id) }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    Belum ada data obat. Klik tombol "Tambah Obat" untuk mulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @push('modals')
    {{-- Modal Form Obat (Tambah / Edit) --}}
    <div class="modal fade" id="modalObat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formObat" action="{{ route('apoteker.obat.store') }}" method="POST" class="ajax-form">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalObatTitle">
                            <i class="fas fa-pills me-2" style="color:var(--medical-green);"></i>Tambah Obat Baru
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Nama Obat <span class="text-danger">*</span></label>
                                <input type="text" name="nama_obat" id="nama_obat" class="form-control" required placeholder="Contoh: Paracetamol 500mg">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Jenis <span class="text-danger">*</span></label>
                                <select name="jenis" id="jenis" class="form-select" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="tablet">Tablet</option>
                                    <option value="kapsul">Kapsul</option>
                                    <option value="sirup">Sirup</option>
                                    <option value="salep">Salep</option>
                                    <option value="injeksi">Injeksi</option>
                                    <option value="drops">Drops</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Satuan <span class="text-danger">*</span></label>
                                <input type="text" name="satuan" id="satuan" class="form-control" required placeholder="strip / botol / pcs">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Stok <span class="text-danger">*</span></label>
                                <input type="number" name="stok" id="stok" class="form-control" min="0" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Harga (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="harga" id="harga" class="form-control" min="0" step="100" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Dosis Default</label>
                                <input type="text" name="dosis" id="dosis" class="form-control" placeholder="Contoh: 3x1 setelah makan">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Keterangan</label>
                                <textarea name="keterangan" id="keterangan" rows="2" class="form-control" placeholder="Catatan tambahan..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-medical">
                            <i class="fas fa-save me-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endpush
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('.btn-edit-obat').on('click', function () {
            const d = $(this).data();
            $('#modalObatTitle').html('<i class="fas fa-edit me-2" style="color:var(--medical-green);"></i>Edit Data Obat');
            $('#formMethod').val('PUT');
            $('#formObat').attr('action', '{{ url("apoteker/obat") }}/' + d.id);
            $('#nama_obat').val(d.nama);
            $('#jenis').val(d.jenis);
            $('#satuan').val(d.satuan);
            $('#stok').val(d.stok);
            $('#harga').val(d.harga);
            $('#dosis').val(d.dosis);
            $('#keterangan').val(d.keterangan);
            const modal = new bootstrap.Modal(document.getElementById('modalObat'));
            modal.show();
        });

        $('#modalObat').on('hidden.bs.modal', function () {
            $('#modalObatTitle').html('<i class="fas fa-pills me-2" style="color:var(--medical-green);"></i>Tambah Obat Baru');
            $('#formMethod').val('POST');
            $('#formObat').attr('action', '{{ route("apoteker.obat.store") }}');
            $('#formObat')[0].reset();
        });
    });
</script>
@endpush
