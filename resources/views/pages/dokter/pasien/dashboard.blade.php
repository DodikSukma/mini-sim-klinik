@extends('layouts.app')
@section('title', 'EMR — ' . $pasien->nama)

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />
    <style>
        .patient-dashboard {
            display: flex;
            gap: 16px;
            align-items: flex-start
        }

        .sidebar-patient {
            flex: 0 0 260px;
            background: rgba(255, 255, 255, .9);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-md);
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-sm);
            padding: 16px;
            position: sticky;
            top: 80px
        }

        .main-patient {
            flex: 1;
            min-width: 0
        }

        .sidebar-section {
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 0
        }

        .sidebar-section:last-child {
            border-bottom: none
        }

        .sidebar-section .section-title {
            font-size: 11px;
            font-weight: 700;
            color: #6b7280;
            letter-spacing: .5px;
            text-transform: uppercase;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px
        }

        .sidebar-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
            font-weight: 600;
            font-size: .85rem;
            border: none;
            width: 100%;
            text-align: left
        }

        .sidebar-btn:hover {
            transform: translateY(-1px)
        }

        .sidebar-btn-green {
            background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green));
            color: #fff;
            box-shadow: 0 4px 12px rgba(16, 185, 129, .25)
        }

        .sidebar-btn-green:hover {
            box-shadow: 0 6px 18px rgba(16, 185, 129, .35);
            color: #fff
        }

        .sidebar-btn-blue {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            box-shadow: 0 4px 12px rgba(99, 102, 241, .25)
        }

        .sidebar-btn-blue:hover {
            box-shadow: 0 6px 18px rgba(99, 102, 241, .35);
            color: #fff
        }

        .sidebar-btn i {
            font-size: 1.1rem
        }

        .patient-header {
            background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green));
            color: #fff;
            border-radius: var(--radius-md);
            padding: 20px 24px;
            margin-bottom: 16px;
            position: relative
        }

        .patient-header .nrm {
            font-size: 1.1rem;
            font-weight: 700;
            opacity: .9
        }

        .patient-header .patient-name {
            font-size: 1.4rem;
            font-weight: 800;
            margin-top: 4px
        }

        .patient-header .small-info {
            font-size: .82rem;
            opacity: .85
        }

        .patient-header .right-info {
            position: absolute;
            top: 20px;
            right: 24px;
            text-align: right
        }

        .nav-tabs-patient {
            background: rgba(255, 255, 255, .9);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-md) var(--radius-md) 0 0;
            box-shadow: var(--shadow-sm);
            padding: 0;
            overflow: hidden;
            border-bottom: none
        }

        .nav-tabs-patient .nav-link {
            border: none;
            border-radius: 0;
            padding: 14px 24px;
            font-weight: 600;
            font-size: .85rem;
            color: #6b7280;
            background: transparent;
            transition: all .2s
        }

        .nav-tabs-patient .nav-link:hover {
            color: var(--medical-dark-green);
            background: var(--medical-light-green)
        }

        .nav-tabs-patient .nav-link.active {
            background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green));
            color: #fff
        }

        .tab-content-patient {
            background: rgba(255, 255, 255, .9);
            backdrop-filter: blur(10px);
            border-radius: 0 0 var(--radius-md) var(--radius-md);
            box-shadow: var(--shadow-sm);
            padding: 24px;
            min-height: 400px
        }

        .form-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-left: 4px solid var(--medical-green);
            border-radius: var(--radius-sm);
            padding: 14px 18px;
            margin-bottom: 10px;
            transition: all .2s
        }

        .form-card:hover {
            box-shadow: 0 4px 12px rgba(16, 185, 129, .12);
            transform: translateX(2px)
        }

        .form-card .form-name {
            font-weight: 700;
            color: var(--medical-dark-green);
            text-decoration: none;
            font-size: .95rem
        }

        .form-card .form-meta {
            font-size: .78rem;
            color: #6b7280;
            margin-top: 4px
        }

        .split-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px
        }

        @media(max-width:992px) {
            .split-col {
                grid-template-columns: 1fr
            }

            .patient-dashboard {
                flex-direction: column
            }

            .sidebar-patient {
                flex: none;
                width: 100%;
                position: static
            }
        }

        .split-col .col-form,
        .split-col .col-history {
            background: #f9fafb;
            border-radius: var(--radius-sm);
            padding: 16px;
            max-height: 600px;
            overflow-y: auto
        }

        .split-col h6 {
            font-weight: 700;
            color: var(--medical-dark-green);
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--medical-light-green)
        }

        .history-entry {
            background: #fff;
            border-left: 3px solid var(--medical-green);
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 10px;
            font-size: .88rem
        }

        .history-entry .entry-meta {
            font-size: .75rem;
            color: #6b7280;
            margin-bottom: 6px
        }

        .history-entry .entry-meta strong {
            color: var(--medical-dark-green)
        }

        .history-entry .soap-row {
            margin-bottom: 3px
        }

        .history-entry .soap-row strong {
            color: var(--medical-dark-green);
            display: inline-block;
            width: 85px
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #9ca3af
        }

        .empty-state i {
            font-size: 2.5rem;
            margin-bottom: 10px;
            opacity: .4
        }

        .reg-detail {
            font-size: .83rem
        }

        .reg-detail .label {
            color: #6b7280;
            width: 80px;
            display: inline-block
        }

        .reg-detail .value {
            color: #1f2937;
            font-weight: 600
        }

        .resep-item-row {
            background: #fff;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 8px;
            border: 1px solid #e5e7eb
        }

        .emr-table-row {
            transition: background .2s
        }

        .emr-table-row:hover {
            background: rgba(16, 185, 129, .04)
        }
    </style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size:.85rem;">
                <li class="breadcrumb-item"><a href="{{ route('dokter.dashboard') }}"><i class="fas fa-home"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('dokter.pasien.index') }}">Daftar Pasien</a></li>
                <li class="breadcrumb-item active">{{ $pasien->nama }}</li>
            </ol>
        </nav>
        <a href="{{ route('dokter.pasien.index') }}" class="btn btn-light border btn-sm"><i
                class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>

    <div class="patient-dashboard">
        {{-- SIDEBAR --}}
        <aside class="sidebar-patient">
            <div class="sidebar-section">
                <div class="section-title"><span><i class="fas fa-tools me-1"></i>AKSI CEPAT</span></div>
                <div class="d-flex flex-column gap-2">
                    <button class="sidebar-btn sidebar-btn-green" id="btnTambahForm">
                        <i class="fas fa-file-medical"></i><span>Tambah Formulir</span>
                    </button>
                    <button class="sidebar-btn sidebar-btn-blue" data-bs-toggle="modal" data-bs-target="#modalInputEmr">
                        <i class="fas fa-notes-medical"></i><span>Input Assesment</span>
                    </button>
                </div>
            </div>

            @if($activeReservasi)
                <div class="sidebar-section">
                    <div class="section-title"><span><i class="fas fa-user-check me-1"></i>STATUS KUNJUNGAN</span></div>
                    <div class="p-3 rounded mb-2 border text-center" style="background: rgba(16, 185, 129, 0.05); border-color: rgba(16, 185, 129, 0.15) !important;">
                        <span class="badge bg-{{ $activeReservasi->status_badge }}">{{ strtoupper($activeReservasi->status_label) }}</span>
                        <div class="small fw-bold text-dark mt-2">No. Antrian: {{ $activeReservasi->no_antrian }}</div>
                        <div class="small text-muted">Poliklinik: {{ $activeReservasi->section->nama ?? '-' }}</div>
                    </div>
                    @if($activeReservasi->status !== 'selesai')
                        <form action="{{ route('dokter.pasien.selesai-periksa', [$pasien->id, $activeReservasi->id]) }}" method="POST" class="ajax-form">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 fw-bold shadow-sm" style="background: linear-gradient(135deg, #10b981, #059669); border: none;">
                                <i class="fas fa-check-circle me-1"></i>Selesai Pemeriksaan
                            </button>
                        </form>
                    @endif
                </div>
            @endif

            <div class="sidebar-section">
                <div class="section-title"><span><i class="fas fa-id-card me-1"></i>DETAIL PASIEN</span></div>
                <div class="reg-detail">
                    <p class="mb-1"><span class="label">No Reg</span> <span
                            class="value">{{ str_pad($pasien->id, 8, '0', STR_PAD_LEFT) }}</span></p>
                    <p class="mb-1"><span class="label">Nama</span> <span
                            class="value">{{ strtoupper($pasien->nama) }}</span></p>
                    <p class="mb-1"><span class="label">Gender</span> <span
                            class="value">{{ $pasien->jenis_kelamin }}</span></p>
                    <p class="mb-1"><span class="label">Tgl Lahir</span> <span
                            class="value">{{ $pasien->tanggal_lahir ? \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('d/m/Y') : '-' }}</span>
                    </p>
                    <p class="mb-1"><span class="label">Umur</span> <span
                            class="value">{{ $pasien->tanggal_lahir ? \Carbon\Carbon::parse($pasien->tanggal_lahir)->age . ' Tahun' : '-' }}</span>
                    </p>
                    <p class="mb-1"><span class="label">No Telp</span> <span
                            class="value">{{ $pasien->no_telp ?? '-' }}</span></p>
                    <p class="mb-1"><span class="label">Alamat</span> <span
                            class="value">{{ $pasien->alamat ?? '-' }}</span></p>
                </div>
            </div>

            <div class="sidebar-section">
                <div class="section-title"><span><i class="fas fa-chart-bar me-1"></i>STATISTIK</span></div>
                <small class="text-muted d-block">
                    Total CPPT: <strong>{{ $cppts->count() }}</strong><br>
                    Total Formulir: <strong>{{ $assesmens->count() }}</strong><br>
                    Total Resep: <strong>{{ $reseps->count() }}</strong><br>
                    Total EMR: <strong>{{ $rekamMedis->count() }}</strong>
                </small>
            </div>
        </aside>

        {{-- MAIN --}}
        <div class="main-patient">
            <div class="patient-header">
                <div class="nrm">{{ str_pad($pasien->id, 8, '0', STR_PAD_LEFT) }}
                    ({{ substr($pasien->jenis_kelamin, 0, 1) }})</div>
                <div class="small-info">
                    {{ $pasien->tanggal_lahir ? \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('d-M-Y') : '-' }} ·
                    {{ $pasien->no_telp ?? '-' }}
                </div>
                <div class="patient-name">{{ strtoupper($pasien->nama) }}</div>
                <div class="right-info">
                    <div class="fw-bold">{{ $pasien->user_id ? 'TERDAFTAR' : 'WALK-IN' }}</div>
                    <small>{{ now()->format('d-m-Y') }}</small>
                </div>
            </div>

            <ul class="nav nav-tabs nav-tabs-patient" role="tablist">
                <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tabAssesmen"><i
                            class="fas fa-list-check me-1"></i>ASSESMEN</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tabEmr"><i
                            class="fas fa-notes-medical me-1"></i>RIWAYAT EMR</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tabCppt"><i
                            class="fas fa-stethoscope me-1"></i>CPPT / SOAP</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tabResep"><i
                            class="fas fa-prescription-bottle-medical me-1"></i>ORDER RESEP</a></li>
            </ul>

            <div class="tab-content tab-content-patient">
                <div class="tab-pane fade show active" id="tabAssesmen">
                    @include('pages.dokter.pasien.partials.tab-assesmen')
                </div>
                <div class="tab-pane fade" id="tabEmr">
                    @include('pages.dokter.pasien.partials.tab-emr')
                </div>
                <div class="tab-pane fade" id="tabCppt">
                    @include('pages.dokter.pasien.partials.tab-cppt')
                </div>
                <div class="tab-pane fade" id="tabResep">
                    @include('pages.dokter.pasien.partials.tab-resep')
                </div>
            </div>
        </div>
    </div>
    @push('modals')
        {{-- MODAL: Pilih Formulir --}}
        <div class="modal fade" id="modalPilihForm" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-file-medical me-2" style="color:var(--medical-green)"></i>Pilih
                            Jenis Formulir</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label fw-bold">Jenis Dokumen</label>
                        <select id="selectDokumen" class="form-select" style="width:100%">
                            <option value="">-- Pilih formulir --</option>
                            @foreach($mdokumens as $md)
                                <option value="{{ $md->slug }}">{{ $md->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-medical" id="btnLanjutForm" disabled><i
                                class="fas fa-arrow-right me-1"></i>Lanjut</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL: Form Dinamis --}}
        <div class="modal fade" id="modalFormDinamis" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-body" id="modalFormBody" style="min-height:300px">
                        <div class="text-center py-5">
                            <div class="spinner-border text-success"></div>
                            <p class="mt-3 text-muted">Memuat...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL: Input Assesment (EMR Baru) --}}
        <div class="modal fade" id="modalInputEmr" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <form action="{{ route('dokter.rekam-medis.store') }}" method="POST" class="ajax-form">
                        @csrf
                        <input type="hidden" name="pasien_id" value="{{ $pasien->id }}">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fas fa-notes-medical me-2"
                                    style="color:var(--medical-green)"></i>Input Assesment Baru</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="p-3 rounded-3 mb-3"
                                style="background:rgba(16,185,129,.04);border:1px solid rgba(16,185,129,.12)">
                                <div class="row small">
                                    <div class="col-6"><strong>Pasien:</strong> {{ strtoupper($pasien->nama) }}</div>
                                    <div class="col-6"><strong>No. RM:</strong> {{ str_pad($pasien->id, 6, '0', STR_PAD_LEFT) }}
                                    </div>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Tanggal <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Keluhan <span class="text-danger">*</span></label>
                                    <textarea name="keluhan" rows="3" class="form-control" required
                                        placeholder="Deskripsikan keluhan pasien..."></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Diagnosa <span class="text-danger">*</span></label>
                                    <textarea name="diagnosa" rows="3" class="form-control" required
                                        placeholder="Diagnosa dokter..."></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Tindakan <span class="text-danger">*</span></label>
                                    <textarea name="tindakan" rows="3" class="form-control" required
                                        placeholder="Tindakan medis..."></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Resep (Catatan)</label>
                                    <textarea name="resep" rows="2" class="form-control"
                                        placeholder="Catatan resep opsional..."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-medical"><i class="fas fa-save me-1"></i>Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endpush
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(function () {
            // Select2
            $('#selectDokumen').select2({ theme: 'bootstrap-5', dropdownParent: $('#modalPilihForm'), placeholder: '-- Pilih formulir --' });

            // Formulir sidebar
            $('#btnTambahForm').on('click', function () {
                $('#selectDokumen').val('').trigger('change');
                $('#btnLanjutForm').prop('disabled', true);
                new bootstrap.Modal('#modalPilihForm').show();
            });
            $('#selectDokumen').on('change', function () { $('#btnLanjutForm').prop('disabled', !$(this).val()) });

            // Lanjut → load form AJAX
            $('#btnLanjutForm').on('click', function () {
                const slug = $('#selectDokumen').val();
                if (!slug) return;
                const pilihModal = bootstrap.Modal.getInstance(document.getElementById('modalPilihForm'));
                if (pilihModal) pilihModal.hide();
                $('#modalFormBody').html('<div class="text-center py-5"><div class="spinner-border text-success"></div><p class="mt-3 text-muted">Memuat...</p></div>');

                // Wait for pilih modal to fully hide before showing next
                setTimeout(function () {
                    new bootstrap.Modal('#modalFormDinamis').show();
                }, 300);

                $.ajax({
                    url: '{{ route("dokter.pasien.dokumen.form", $pasien->id) }}',
                    type: 'GET', data: { slug }, headers: { 'Accept': 'text/html' }
                })
                    .done(function (html) { $('#modalFormBody').html(html) })
                    .fail(function (xhr) {
                        let msg = xhr.responseJSON?.message || xhr.responseText || 'Error';
                        if (msg.length > 600) msg = msg.substring(0, 600) + '...';
                        $('#modalFormBody').html('<div class="alert alert-danger m-3"><strong>Gagal (HTTP ' + xhr.status + ')</strong><hr><small><code>' + $('<div>').text(msg).html() + '</code></small></div>');
                    });
            });

            // Delete dokumen
            $(document).on('click', '.btn-hapus-dokumen', function () {
                const url = $(this).data('url');
                Swal.fire({ title: 'Hapus formulir?', text: 'Formulir akan dinonaktifkan.', icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal', confirmButtonColor: '#ef4444' })
                    .then(r => { if (r.isConfirmed) { $.ajax({ url, type: 'DELETE', success: res => { Swal.fire('Berhasil', res.message, 'success').then(() => location.reload()) }, error: () => Swal.fire('Gagal', 'Tidak bisa hapus.', 'error') }) } });
            });

            // Cleanup backdrops on modal hidden
            $(document).on('hidden.bs.modal', '.modal', function () {
                if ($('.modal.show').length === 0) {
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open').css({ overflow: '', paddingRight: '' });
                }
            });
        });
    </script>
@endpush