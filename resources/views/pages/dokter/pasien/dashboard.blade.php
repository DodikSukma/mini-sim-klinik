@extends('layouts.app')

@section('title', 'Dashboard Pasien — ' . $pasien->nama)

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet"/>
<style>
    /* ============ Layout dashboard ============ */
    .patient-dashboard { display: flex; gap: 16px; align-items: flex-start; }
    .sidebar-patient {
        flex: 0 0 280px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        padding: 16px;
        position: sticky;
        top: 80px;
    }
    .main-patient { flex: 1; min-width: 0; }

    /* Sidebar section headers */
    .sidebar-section {
        border-bottom: 1px solid #e5e7eb;
        padding: 12px 0;
    }
    .sidebar-section:last-child { border-bottom: none; }
    .sidebar-section .section-title {
        font-size: 11px;
        font-weight: 700;
        color: #6b7280;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    /* Card tambah formulir */
    .card-tambah-form {
        background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green));
        color: #fff;
        border-radius: 12px;
        padding: 24px;
        text-align: center;
        cursor: pointer;
        transition: all .3s ease;
        margin: 12px 0;
    }
    .card-tambah-form:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16,185,129,0.4); }
    .card-tambah-form i { font-size: 2.5rem; display: block; margin-bottom: 8px; }

    /* Header pasien */
    .patient-header {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff;
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 16px;
        position: relative;
    }
    .patient-header .nrm { font-size: 1.2rem; font-weight: 700; }
    .patient-header .patient-name { font-size: 1.5rem; font-weight: 700; margin-top: 6px; }
    .patient-header .small-info { font-size: 0.85rem; opacity: .9; }
    .patient-header .alergi-badge {
        background: #10b981;
        border: none;
        color: #fff;
        padding: 10px 24px;
        border-radius: 6px;
        font-weight: 700;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }
    .patient-header .right-info {
        position: absolute;
        top: 20px;
        right: 24px;
        text-align: right;
    }

    /* Tab navigation */
    .nav-tabs-patient {
        background: #fff;
        border-radius: 12px 12px 0 0;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        padding: 0;
        overflow: hidden;
        border-bottom: none;
    }
    .nav-tabs-patient .nav-link {
        border: none;
        border-radius: 0;
        padding: 16px 32px;
        font-weight: 600;
        color: #6b7280;
        background: transparent;
    }
    .nav-tabs-patient .nav-link:hover { color: var(--medical-dark-green); background: var(--medical-light-green); }
    .nav-tabs-patient .nav-link.active {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff;
    }

    /* Tab content */
    .tab-content-patient {
        background: #fff;
        border-radius: 0 0 12px 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        padding: 24px;
        min-height: 500px;
    }

    /* Assesmen form card */
    .form-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-left: 4px solid var(--medical-green);
        border-radius: 10px;
        padding: 16px 20px;
        margin-bottom: 12px;
        transition: all .2s ease;
    }
    .form-card:hover { box-shadow: 0 4px 15px rgba(16,185,129,0.15); transform: translateX(2px); }
    .form-card .form-name { font-weight: 700; color: var(--medical-dark-green); text-decoration: none; font-size: 1rem; }
    .form-card .form-meta { font-size: 0.8rem; color: #6b7280; margin-top: 6px; }
    .form-card .btn-action { padding: 4px 10px; border-radius: 6px; font-size: 0.85rem; }

    /* CPPT/Resep split layout */
    .split-col { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    @media (max-width: 992px) { .split-col { grid-template-columns: 1fr; } }
    .split-col .col-form, .split-col .col-history {
        background: #f9fafb;
        border-radius: 10px;
        padding: 16px;
        max-height: 620px;
        overflow-y: auto;
    }
    .split-col h6 {
        font-weight: 700;
        color: var(--medical-dark-green);
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 2px solid var(--medical-light-green);
    }

    /* History entry card */
    .history-entry {
        background: #fff;
        border-left: 3px solid #6366f1;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 10px;
        font-size: 0.9rem;
    }
    .history-entry .entry-meta { font-size: 0.75rem; color: #6b7280; margin-bottom: 6px; }
    .history-entry .entry-meta strong { color: var(--medical-dark-green); }
    .history-entry .soap-row { margin-bottom: 4px; }
    .history-entry .soap-row strong { color: #6366f1; display: inline-block; width: 90px; }

    /* Empty state */
    .empty-state { text-align: center; padding: 40px 20px; color: #9ca3af; }
    .empty-state i { font-size: 3rem; margin-bottom: 12px; opacity: .5; }

    /* Detail registrasi list */
    .reg-detail { font-size: 0.85rem; }
    .reg-detail .label { color: #6b7280; width: 90px; display: inline-block; }
    .reg-detail .value { color: #1f2937; font-weight: 600; }

    /* Resep item repeater */
    .resep-item-row {
        background: #fff;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 10px;
        border: 1px solid #e5e7eb;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dokter.dashboard') }}"><i class="fas fa-home"></i></a></li>
            <li class="breadcrumb-item"><a href="{{ route('dokter.pasien.index') }}">Daftar Pasien</a></li>
            <li class="breadcrumb-item active">{{ $pasien->nama }}</li>
        </ol>
    </nav>
    <a href="{{ route('dokter.pasien.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="patient-dashboard">

    {{-- ============================================================
         SIDEBAR KIRI
    ============================================================ --}}
    <aside class="sidebar-patient">
        {{-- Tambah Formulir --}}
        <div class="sidebar-section">
            <div class="section-title">
                <span><i class="fas fa-plus-circle me-1"></i>TAMBAH FORMULIR</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="card-tambah-form" id="btnTambahForm">
                <i class="fas fa-file-medical"></i>
                <div>Formulir</div>
            </div>
        </div>

        {{-- Detail Registrasi --}}
        <div class="sidebar-section">
            <div class="section-title">
                <span><i class="fas fa-id-card me-1"></i>DETAIL REGISTRASI</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="reg-detail">
                <p class="mb-2"><span class="label">No Reg</span> <span class="value">{{ str_pad($pasien->id, 8, '0', STR_PAD_LEFT) }}</span></p>
                <p class="mb-2"><span class="label">Nama</span> <span class="value">{{ strtoupper($pasien->nama) }}</span></p>
                <p class="mb-2"><span class="label">Gender</span> <span class="value">{{ $pasien->jenis_kelamin }}</span></p>
                <p class="mb-2"><span class="label">Tgl Lahir</span> <span class="value">{{ $pasien->tanggal_lahir ? \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('d/m/Y') : '-' }}</span></p>
                <p class="mb-2"><span class="label">Umur</span> <span class="value">
                    {{ $pasien->tanggal_lahir ? \Carbon\Carbon::parse($pasien->tanggal_lahir)->age . ' Tahun' : '-' }}
                </span></p>
                <p class="mb-2"><span class="label">No Telp</span> <span class="value">{{ $pasien->no_telp ?? '-' }}</span></p>
                <p class="mb-2"><span class="label">Alamat</span> <span class="value">{{ $pasien->alamat ?? '-' }}</span></p>
            </div>
        </div>

        {{-- History (shortcut ke EMR lama) --}}
        <div class="sidebar-section">
            <div class="section-title">
                <span><i class="fas fa-history me-1"></i>HISTORY KUNJUNGAN</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <small class="text-muted d-block">
                Total CPPT: <strong>{{ $cppts->count() }}</strong><br>
                Total Formulir: <strong>{{ $assesmens->count() }}</strong><br>
                Total Resep: <strong>{{ $reseps->count() }}</strong>
            </small>
        </div>
    </aside>

    {{-- ============================================================
         MAIN CONTENT
    ============================================================ --}}
    <div class="main-patient">
        {{-- Patient Header --}}
        <div class="patient-header">
            <div class="nrm">{{ str_pad($pasien->id, 8, '0', STR_PAD_LEFT) }} ({{ substr($pasien->jenis_kelamin, 0, 1) }})</div>
            <div class="small-info">
                {{ $pasien->tanggal_lahir ? \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('d-M-Y') : '-' }}
            </div>
            <div class="small-info">{{ $pasien->no_telp ?? '-' }}</div>
            <div class="patient-name">{{ strtoupper($pasien->nama) }}</div>

            <button class="alergi-badge" type="button">
                <i class="fas fa-exclamation-triangle me-1"></i>Alergi
            </button>

            <div class="right-info">
                <div class="fw-bold">{{ $pasien->user_id ? 'TERDAFTAR' : 'WALK-IN' }}</div>
                <small>{{ now()->format('d-m-Y') }}</small>
            </div>
        </div>

        {{-- Tabs --}}
        <ul class="nav nav-tabs nav-tabs-patient" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#tabAssesmen" role="tab">
                    <i class="fas fa-list-check me-2"></i>ASSESMEN
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tabCppt" role="tab">
                    <i class="fas fa-stethoscope me-2"></i>CPPT / SOAP
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tabResep" role="tab">
                    <i class="fas fa-prescription-bottle-medical me-2"></i>ORDER RESEP
                </a>
            </li>
        </ul>

        <div class="tab-content tab-content-patient">
            {{-- ============= TAB 1: ASSESMEN ============= --}}
            <div class="tab-pane fade show active" id="tabAssesmen">
                @include('pages.dokter.pasien.partials.tab-assesmen')
            </div>

            {{-- ============= TAB 2: CPPT / SOAP ============= --}}
            <div class="tab-pane fade" id="tabCppt">
                @include('pages.dokter.pasien.partials.tab-cppt')
            </div>

            {{-- ============= TAB 3: ORDER RESEP ============= --}}
            <div class="tab-pane fade" id="tabResep">
                @include('pages.dokter.pasien.partials.tab-resep')
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     MODAL: Pilih Jenis Formulir (select2)
============================================================ --}}
<div class="modal fade" id="modalPilihForm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 14px;">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green)); color: white;">
                <h5 class="modal-title"><i class="fas fa-file-medical me-2"></i>Pilih Jenis Formulir</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label class="form-label fw-bold">Jenis Dokumen</label>
                <select id="selectDokumen" class="form-select" style="width:100%">
                    <option value="">-- Pilih formulir --</option>
                    @foreach($mdokumens as $md)
                        <option value="{{ $md->slug }}">{{ $md->nama }}</option>
                    @endforeach
                </select>
                <small class="text-muted d-block mt-2">
                    Pilih formulir yang ingin dibuat. Modal form spesifik akan otomatis muncul.
                </small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-medical" id="btnLanjutForm" disabled>
                    <i class="fas fa-arrow-right me-1"></i>Lanjut
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     MODAL: Container Form Dinamis (body diisi via AJAX)
============================================================ --}}
<div class="modal fade" id="modalFormDinamis" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 14px;">
            <div class="modal-body" id="modalFormBody" style="min-height: 300px;">
                <div class="text-center py-5">
                    <div class="spinner-border text-success" role="status"></div>
                    <p class="mt-3 text-muted">Memuat formulir...</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(function () {
    // ==========================================================
    // INIT select2 untuk pilih formulir
    // ==========================================================
    $('#selectDokumen').select2({
        theme: 'bootstrap-5',
        dropdownParent: $('#modalPilihForm'),
        placeholder: '-- Pilih formulir --',
    });

    // ==========================================================
    // Klik "Formulir" sidebar → buka modal pilih dokumen
    // ==========================================================
    $('#btnTambahForm').on('click', function () {
        $('#selectDokumen').val('').trigger('change');
        $('#btnLanjutForm').prop('disabled', true);
        new bootstrap.Modal('#modalPilihForm').show();
    });

    // Enable tombol lanjut saat dokumen dipilih
    $('#selectDokumen').on('change', function () {
        $('#btnLanjutForm').prop('disabled', !$(this).val());
    });

    // ==========================================================
    // Klik Lanjut → load form spesifik via AJAX ke dispatcher
    // ==========================================================
    $('#btnLanjutForm').on('click', function () {
        const slug = $('#selectDokumen').val();
        if (!slug) return;

        // Tutup modal pilih, buka modal form dinamis
        bootstrap.Modal.getInstance(document.getElementById('modalPilihForm')).hide();
        $('#modalFormBody').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-success"></div>
                <p class="mt-3 text-muted">Memuat formulir...</p>
            </div>
        `);
        new bootstrap.Modal('#modalFormDinamis').show();

        // Fetch form HTML dari dispatcher.
        // Override Accept header: kita EXPECT HTML (bukan JSON) untuk body modal.
        $.ajax({
            url: '{{ route("dokter.pasien.dokumen.form", $pasien->id) }}',
            type: 'GET',
            data: { slug: slug },
            headers: { 'Accept': 'text/html' },
        })
        .done(function (html) {
            $('#modalFormBody').html(html);
        })
        .fail(function (xhr) {
            // Show actual server response biar debugging nggak buta.
            let msg = xhr.responseJSON?.message
                   || xhr.responseText
                   || 'Unknown error';
            // Truncate HTML error page biar nggak floods modal
            if (msg.length > 800) msg = msg.substring(0, 800) + '...';

            $('#modalFormBody').html(`
                <div class="alert alert-danger m-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Gagal memuat formulir (HTTP ${xhr.status})</strong>
                    <hr>
                    <small><code style="white-space: pre-wrap;">${$('<div>').text(msg).html()}</code></small>
                    <hr>
                    <small class="text-muted">Cek: (1) slug di config/dokumen-forms.php,
                    (2) <code>php artisan config:clear</code>,
                    (3) browser console / storage/logs/laravel.log</small>
                </div>
            `);
        });
    });

    // ==========================================================
    // Delete dokumen dari list assesmen
    // ==========================================================
    $(document).on('click', '.btn-hapus-dokumen', function () {
        const url = $(this).data('url');
        Swal.fire({
            title: 'Hapus formulir?',
            text: 'Formulir akan dinonaktifkan dari daftar.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#ef4444',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url, type: 'DELETE',
                    success: (res) => {
                        Swal.fire('Berhasil', res.message, 'success')
                            .then(() => location.reload());
                    },
                    error: () => Swal.fire('Gagal', 'Tidak bisa hapus dokumen.', 'error'),
                });
            }
        });
    });
});
</script>
@endpush
