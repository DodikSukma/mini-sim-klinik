@extends('layouts.app')

@section('title', 'Mini EMR - Rekam Medis')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
                <i class="fas fa-notes-medical"></i>
            </div>
            <h3 class="page-title">Mini EMR - Rekam Medis</h3>
        </div>
        <button type="button" class="btn btn-medical" data-bs-toggle="modal" data-bs-target="#modalEmr">
            <i class="fas fa-plus me-1"></i> Input EMR Baru
        </button>
    </div>

    <div class="card card-medical">
        <div class="card-header">
            <i class="fas fa-clipboard-list me-2"></i>Riwayat Pemeriksaan
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Tanggal</th><th>Pasien</th><th>Keluhan</th>
                            <th>Diagnosa</th><th>Tindakan</th>
                            <th class="text-center" style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekamMedis as $i => $rm)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $rm->tanggal->format('d M Y') }}</td>
                                <td>
                                    <strong>{{ $rm->pasien->nama ?? '-' }}</strong><br>
                                    <small class="text-muted">No. RM: {{ str_pad($rm->pasien_id, 6, '0', STR_PAD_LEFT) }}</small>
                                </td>
                                <td>{{ \Illuminate\Support\Str::limit($rm->keluhan, 40) }}</td>
                                <td><span class="badge" style="background:rgba(6,182,212,0.1);color:#0e7490;border:1px solid rgba(6,182,212,0.2);">{{ \Illuminate\Support\Str::limit($rm->diagnosa, 35) }}</span></td>
                                <td>{{ \Illuminate\Support\Str::limit($rm->tindakan, 40) }}</td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('dokter.rekam-medis.print', $rm->id) }}" target="_blank"
                                           class="btn-action btn-action-print" title="Cetak Form PDF">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <button class="btn-action btn-action-view btn-view-emr"
                                                data-id="{{ $rm->id }}" title="Lihat / Edit">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn-action btn-action-delete btn-confirm-delete"
                                                data-url="{{ route('dokter.rekam-medis.destroy', $rm->id) }}"
                                                title="Hapus EMR">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>
                                    Belum ada rekam medis. Silakan input pemeriksaan pertama Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@push('modals')
    {{-- Modal View / Edit EMR --}}
    <div class="modal fade" id="modalViewEmr" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <form id="formEditEmr" method="POST" class="ajax-form">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-eye me-2" style="color:var(--medical-green);"></i>Detail / Edit Rekam Medis
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="p-3 rounded-3 mb-3" style="background:rgba(16,185,129,0.04);border:1px solid rgba(16,185,129,0.1);">
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">Nama Pasien</small>
                                    <div class="fw-bold" id="viewNamaPasien">-</div>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">No. RM</small>
                                    <div class="fw-bold" id="viewNoRm">-</div>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Tanggal</small>
                                    <div class="fw-bold" id="viewTanggalDisplay">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tanggal Pemeriksaan <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" id="editTanggal" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Pasien</label>
                                <input type="text" id="editPasienReadonly" class="form-control" readonly>
                                <input type="hidden" name="pasien_id" id="editPasienId">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Keluhan <span class="text-danger">*</span></label>
                                <textarea name="keluhan" id="editKeluhan" rows="3" class="form-control" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Diagnosa <span class="text-danger">*</span></label>
                                <textarea name="diagnosa" id="editDiagnosa" rows="3" class="form-control" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tindakan <span class="text-danger">*</span></label>
                                <textarea name="tindakan" id="editTindakan" rows="3" class="form-control" required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Resep (Catatan Umum)</label>
                                <textarea name="resep" id="editResep" rows="3" class="form-control"></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted">
                                    Detail Resep Obat (read-only — sudah diteruskan ke apoteker)
                                </label>
                                <div class="table-responsive">
                                    <table class="table table-sm align-middle">
                                        <thead>
                                            <tr>
                                                <th style="width: 40px;">#</th>
                                                <th>Nama Obat</th>
                                                <th style="width: 90px;">Jumlah</th>
                                                <th>Aturan Pakai</th>
                                            </tr>
                                        </thead>
                                        <tbody id="viewResepItems">
                                            <tr><td colspan="4" class="text-center text-muted">-</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Tutup
                        </button>
                        <button type="submit" class="btn btn-medical">
                            <i class="fas fa-save me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Form Input EMR --}}
    <div class="modal fade" id="modalEmr" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <form id="formEmr" action="{{ route('dokter.rekam-medis.store') }}" method="POST" class="ajax-form">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-notes-medical me-2" style="color:var(--medical-green);"></i>Input Rekam Medis Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Pasien <span class="text-danger">*</span></label>
                                <select name="pasien_id" class="form-select" required>
                                    <option value="">-- Pilih Pasien --</option>
                                    @foreach($pasiens as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama }} (No. RM: {{ str_pad($p->id, 6, '0', STR_PAD_LEFT) }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tanggal Pemeriksaan <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>

                            <div class="col-12"><hr style="border-color:rgba(16,185,129,0.15);"><h6 style="color:var(--medical-dark-green);font-weight:700;"><i class="fas fa-comment-medical me-1"></i>1. Anamnesis (Keluhan)</h6></div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Keluhan Utama <span class="text-danger">*</span></label>
                                <textarea name="keluhan" rows="3" class="form-control" required placeholder="Deskripsikan keluhan pasien secara lengkap..."></textarea>
                            </div>

                            <div class="col-12"><hr style="border-color:rgba(16,185,129,0.15);"><h6 style="color:var(--medical-dark-green);font-weight:700;"><i class="fas fa-stethoscope me-1"></i>2. Diagnosa</h6></div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Diagnosa Dokter <span class="text-danger">*</span></label>
                                <textarea name="diagnosa" rows="2" class="form-control" required placeholder="Contoh: ISPA akut dengan demam ringan"></textarea>
                            </div>

                            <div class="col-12"><hr style="border-color:rgba(16,185,129,0.15);"><h6 style="color:var(--medical-dark-green);font-weight:700;"><i class="fas fa-hand-holding-medical me-1"></i>3. Tindakan</h6></div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Tindakan Medis <span class="text-danger">*</span></label>
                                <textarea name="tindakan" rows="3" class="form-control" required placeholder="Tindakan yang dilakukan: pemeriksaan fisik, vital sign, edukasi, dll."></textarea>
                            </div>

                            <div class="col-12"><hr style="border-color:rgba(16,185,129,0.15);"><h6 style="color:var(--medical-dark-green);font-weight:700;"><i class="fas fa-prescription me-1"></i>4. Resep Obat</h6></div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Resep (Catatan Umum)</label>
                                <textarea name="resep" rows="3" class="form-control" placeholder="Tulis resep dokter. Bisa juga gunakan detail item resep di bawah."></textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted">Detail Resep (opsional, akan diteruskan ke Apoteker)</label>
                                <div id="resepItemsContainer"></div>
                                <button type="button" class="btn btn-sm btn-outline-success mt-2" id="btnAddResepItem">
                                    <i class="fas fa-plus me-1"></i>Tambah Item Obat
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-medical">
                            <i class="fas fa-save me-1"></i>Simpan EMR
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
        let itemIndex = 0;

        const obatOptions = `
            <option value="">-- Pilih Obat --</option>
            @foreach($obats as $o)
                <option value="{{ $o->id }}">{{ $o->nama_obat }} (Stok: {{ $o->stok }})</option>
            @endforeach
        `;

        $('#btnAddResepItem').on('click', function () {
            const row = `
                <div class="row g-2 mb-2 resep-item-row p-2 rounded-3" style="background:rgba(16,185,129,0.03);border:1px solid rgba(16,185,129,0.1);">
                    <div class="col-md-5">
                        <select name="resep_items[${itemIndex}][obat_id]" class="form-select form-select-sm" required>
                            ${obatOptions}
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="resep_items[${itemIndex}][jumlah]" class="form-control form-control-sm" placeholder="Jumlah" min="1" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="resep_items[${itemIndex}][aturan]" class="form-control form-control-sm" placeholder="Aturan pakai (ex: 3x1 sesudah makan)" required>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-sm btn-danger w-100 btn-remove-item" style="border-radius:8px;"><i class="fas fa-times"></i></button>
                    </div>
                </div>
            `;
            $('#resepItemsContainer').append(row);
            itemIndex++;
        });

        $(document).on('click', '.btn-remove-item', function () {
            $(this).closest('.resep-item-row').remove();
        });

        $('#modalEmr').on('hidden.bs.modal', function () {
            $('#formEmr')[0].reset();
            $('#resepItemsContainer').empty();
            itemIndex = 0;
        });
         $('#modalEmr').on('show.bs.modal', function () {
            itemIndex = 0;
        });
        // =============================================================
        // Handler tombol "Lihat / Edit" — fetch detail EMR via AJAX,
        // lalu populate ke modal #modalViewEmr untuk di-edit oleh dokter.
        // =============================================================
        $(document).on('click', '.btn-view-emr', function () {
            const emrId = $(this).data('id');
            const urlEdit   = '{{ url("dokter/rekam-medis") }}/' + emrId + '/edit';
            const urlUpdate = '{{ url("dokter/rekam-medis") }}/' + emrId;

            // Loading state via SweetAlert2
            Swal.fire({
                title: 'Memuat data...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: urlEdit,
                method: 'GET',
                dataType: 'json'
            }).done(function (res) {
                Swal.close();

                if (res.status !== 'success') {
                    Swal.fire('Gagal', res.message || 'Tidak dapat memuat EMR', 'error');
                    return;
                }

                const emr = res.data;

                // Isi bagian info pasien (read-only display)
                $('#viewNamaPasien').text(emr.pasien ? emr.pasien.nama : '-');
                $('#viewNoRm').text('RM-' + String(emr.pasien_id).padStart(6, '0'));
                $('#viewTanggalDisplay').text(emr.tanggal ? emr.tanggal.substring(0, 10) : '-');

                // Isi form field yang editable
                $('#editTanggal').val(emr.tanggal ? emr.tanggal.substring(0, 10) : '');
                $('#editPasienId').val(emr.pasien_id);
                $('#editPasienReadonly').val(emr.pasien ? emr.pasien.nama : '-');
                $('#editKeluhan').val(emr.keluhan || '');
                $('#editDiagnosa').val(emr.diagnosa || '');
                $('#editTindakan').val(emr.tindakan || '');
                $('#editResep').val(emr.resep || '');

                // Render resep items (read-only)
                const $tbody = $('#viewResepItems').empty();
                if (emr.resep_items && emr.resep_items.length > 0) {
                    emr.resep_items.forEach(function (item, idx) {
                        const namaObat = item.obat ? item.obat.nama_obat : '-';
                        const satuan   = item.obat ? (item.obat.satuan || '') : '';
                        $tbody.append(`
                            <tr>
                                <td>${idx + 1}</td>
                                <td>${namaObat}</td>
                                <td>${item.jumlah} ${satuan}</td>
                                <td>${item.aturan || '-'}</td>
                            </tr>
                        `);
                    });
                } else {
                    $tbody.append('<tr><td colspan="4" class="text-center text-muted">Tidak ada item resep obat</td></tr>');
                }

                // Set action URL form edit, lalu tampilkan modal
                $('#formEditEmr').attr('action', urlUpdate);
                new bootstrap.Modal(document.getElementById('modalViewEmr')).show();

            }).fail(function (xhr) {
                Swal.close();
                const msg = (xhr.responseJSON && xhr.responseJSON.message)
                            ? xhr.responseJSON.message
                            : 'Terjadi kesalahan saat memuat EMR.';
                Swal.fire('Error', msg, 'error');
            });
        });

        // Reset form edit saat modal view ditutup
        $('#modalViewEmr').on('hidden.bs.modal', function () {
            $('#formEditEmr')[0].reset();
            $('#viewResepItems').html('<tr><td colspan="4" class="text-center text-muted">-</td></tr>');
        });
    });
</script>
@endpush
