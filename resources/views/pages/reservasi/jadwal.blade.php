@extends('layouts.app')

@section('title', 'Buat Reservasi')

@section('content')

{{-- ================================================================
     PROGRESS STEPS INDICATOR
================================================================ --}}
<div class="mb-4">
    <div class="d-flex align-items-center gap-0" id="stepIndicator">
        @foreach([['1','Pilih Poli','clinic-medical'], ['2','Pilih Jadwal','user-md'], ['3','Konfirmasi','calendar-check']] as $idx => $step)
            <div class="step-item {{ $idx === 0 ? 'active' : '' }}" id="stepItem{{ $step[0] }}"
                 style="flex:1;text-align:center;padding:12px 0;position:relative;">
                <div class="step-circle mx-auto mb-1"
                     style="width:36px;height:36px;border-radius:50%;background:{{ $idx===0 ? 'linear-gradient(135deg,var(--medical-green),var(--medical-dark-green))' : '#e5e7eb' }};color:{{ $idx===0 ? '#fff' : '#9ca3af' }};display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem;transition:all .3s;">
                    <i class="fas fa-{{ $step[2] }}" style="font-size:.75rem;"></i>
                </div>
                <small class="d-block fw-semibold" style="font-size:.72rem;color:{{ $idx===0 ? 'var(--medical-dark-green)' : '#9ca3af' }};transition:color .3s;" id="stepLabel{{ $step[0] }}">{{ $step[1] }}</small>
                @if($idx < 2)
                    <div style="position:absolute;top:22px;left:calc(50% + 18px);right:calc(-50% + 18px);height:2px;background:#e5e7eb;z-index:0;" class="step-connector" id="stepConnector{{ $step[0] }}"></div>
                @endif
            </div>
        @endforeach
    </div>
</div>

{{-- ================================================================
     STEP 1 — PILIH POLI
================================================================ --}}
<div id="step1">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
            <i class="fas fa-clinic-medical"></i>
        </div>
        <div>
            <h3 class="page-title mb-0">Pilih Poli Klinik</h3>
            <small class="text-muted">Langkah 1 dari 3 — Tentukan poliklinik yang sesuai kebutuhan Anda</small>
        </div>
    </div>

    @if($sections->isEmpty())
        <div class="card card-medical">
            <div class="card-body text-center text-muted py-5">
                <i class="fas fa-clinic-medical fa-2x mb-3 d-block" style="color:#d1d5db;"></i>
                Belum ada poli aktif. Hubungi administrator.
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($sections as $s)
                <div class="col-md-4 col-sm-6">
                    <button type="button" class="btn-step btn-poli-select w-100 h-100 text-start"
                            data-section-id="{{ $s->id }}"
                            data-section-nama="{{ $s->nama }}">
                        <div class="poli-icon-wrap">
                            <i class="fas {{ $s->icon ?? 'fa-clinic-medical' }}"></i>
                        </div>
                        <strong class="d-block mt-3 poli-nama">{{ $s->nama }}</strong>
                        @if($s->keterangan)
                            <small class="text-muted d-block mt-1" style="font-size:.8rem;line-height:1.4;">
                                {{ $s->keterangan }}
                            </small>
                        @endif
                        <span class="d-inline-block mt-2"
                              style="font-size:.72rem;color:var(--medical-dark-green);background:rgba(16,185,129,.08);padding:3px 10px;border-radius:20px;font-weight:600;">
                            Kode: {{ $s->kode_antrian }}
                        </span>
                        <div class="poli-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </button>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- ================================================================
     STEP 2 — PILIH JADWAL DOKTER
================================================================ --}}
<div id="step2" style="display:none;">
    <div class="d-flex align-items-center gap-3 mb-4">
        <button type="button" id="btnBackToPoli" class="btn btn-light btn-sm border px-3">
            <i class="fas fa-arrow-left me-1"></i>Ganti Poli
        </button>
        <div>
            <h3 class="page-title mb-0">Pilih Jadwal Dokter</h3>
            <small class="text-muted">
                Langkah 2 dari 3 —
                <span class="fw-semibold" id="selectedPoliLabel" style="color:var(--medical-dark-green);"></span>
            </small>
        </div>
    </div>

    {{-- Doctor cards container (filled via AJAX) --}}
    <div id="dokterCards" class="row g-3">
        <div class="col-12 text-center py-5 text-muted" id="dokterPlaceholder">
            <div class="spinner-border mb-3" style="color:var(--medical-green);" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p>Memuat jadwal dokter...</p>
        </div>
    </div>
</div>

{{-- ================================================================
     STEP 3 — FORM RESERVASI
================================================================ --}}
<div id="step3" style="display:none;">
    <div class="d-flex align-items-center gap-3 mb-4">
        <button type="button" id="btnBackToDokter" class="btn btn-light btn-sm border px-3">
            <i class="fas fa-arrow-left me-1"></i>Ganti Jadwal
        </button>
        <div>
            <h3 class="page-title mb-0">Konfirmasi Reservasi</h3>
            <small class="text-muted">Langkah 3 dari 3 — Lengkapi data dan kirim reservasi</small>
        </div>
    </div>

    {{-- Summary card --}}
    <div class="card card-medical mb-4" style="border-left:4px solid var(--medical-green);">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3" style="color:var(--medical-dark-green);">
                <i class="fas fa-info-circle me-2"></i>Ringkasan Pilihan
            </h6>
            <div class="row g-3">
                <div class="col-sm-4">
                    <small class="text-muted d-block" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.05em;">Poli</small>
                    <strong id="summaryPoli" class="d-block mt-1">—</strong>
                </div>
                <div class="col-sm-4">
                    <small class="text-muted d-block" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.05em;">Dokter</small>
                    <strong id="summaryDokter" class="d-block mt-1">—</strong>
                </div>
                <div class="col-sm-4">
                    <small class="text-muted d-block" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.05em;">Jadwal Praktik</small>
                    <strong id="summaryJadwal" class="d-block mt-1">—</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- Reservation form — uses ajax-form (handled by main.js) --}}
    <div class="card card-medical">
        <div class="card-header">
            <i class="fas fa-calendar-plus me-2" style="color:var(--medical-green);"></i>Detail Reservasi
        </div>
        <div class="card-body p-4">
            <form action="{{ route('pasien.reservasi.store') }}" method="POST" class="ajax-form">
                @csrf
                {{-- Hidden: section_id dan jadwal_id terisi via JS --}}
                <input type="hidden" name="section_id" id="formSectionId">
                <input type="hidden" name="jadwal_id"  id="formJadwalId">

                {{-- Jenis Layanan --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Jenis Layanan <span class="text-danger">*</span>
                    </label>
                    <div class="d-flex gap-3">
                        <label class="layanan-option flex-fill">
                            <input type="radio" name="layanan" value="bpjs" id="layananBpjs" required>
                            <div class="layanan-card">
                                <i class="fas fa-id-card-clip text-primary"></i>
                                <strong class="d-block mt-2">BPJS</strong>
                                <small class="text-muted">Pakai kartu BPJS</small>
                            </div>
                        </label>
                        <label class="layanan-option flex-fill">
                            <input type="radio" name="layanan" value="umum" id="layananUmum" required>
                            <div class="layanan-card">
                                <i class="fas fa-money-bill-wave text-success"></i>
                                <strong class="d-block mt-2">Umum</strong>
                                <small class="text-muted">Bayar tunai</small>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- No. BPJS — tampil hanya saat layanan = BPJS --}}
                <div id="bpjsInputWrap" class="mb-4" style="display:none;">
                    <div class="p-3 rounded-3" style="background:rgba(59,130,246,0.06);border:1.5px solid rgba(59,130,246,0.25);">
                        <label class="form-label fw-bold" for="noBpjs">
                            <i class="fas fa-id-card-clip text-primary me-1"></i>
                            Nomor Kartu BPJS Kesehatan <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="no_bpjs" id="noBpjs"
                               class="form-control form-control-lg"
                               maxlength="13"
                               inputmode="numeric"
                               pattern="\d{13}"
                               placeholder="Masukkan 13 digit nomor BPJS"
                               autocomplete="off"
                               style="font-size:1.1rem;letter-spacing:.12em;font-weight:600;">
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Sesuai angka di bagian belakang kartu BPJS Kesehatan Anda.
                            </small>
                            <small id="bpjsCharCount" class="fw-semibold" style="color:#3b82f6;">0 / 13</small>
                        </div>
                    </div>
                </div>

                {{-- Tanggal Reservasi --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">
                        Tanggal Reservasi <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="tanggal_reservasi"
                           min="{{ date('Y-m-d') }}"
                           value="{{ date('Y-m-d') }}"
                           class="form-control" style="max-width:260px;" required>
                </div>

                {{-- Catatan --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">Catatan / Keluhan Awal</label>
                    <textarea name="catatan" rows="3" class="form-control"
                              placeholder="Opsional — jelaskan keluhan atau catatan singkat Anda..."></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-medical px-5">
                        <i class="fas fa-paper-plane me-2"></i>Buat Reservasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
/* ── Step indicator ──────────────────────────────────────── */
.step-circle.done {
    background: linear-gradient(135deg,var(--medical-green),var(--medical-dark-green)) !important;
    color: #fff !important;
}
.step-connector.done { background: var(--medical-green) !important; }

/* ── Poli cards (Step 1) ─────────────────────────────────── */
.btn-step {
    background: rgba(255,255,255,0.9);
    border: 2px solid #e5e7eb;
    border-radius: 16px;
    padding: 24px 20px;
    cursor: pointer;
    transition: all .25s ease;
    position: relative;
    overflow: hidden;
}
.btn-step::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--medical-green), var(--medical-dark-green));
    transform: scaleX(0);
    transition: transform .25s;
}
.btn-step:hover, .btn-step.selected {
    border-color: var(--medical-green);
    background: linear-gradient(135deg,rgba(16,185,129,.05),rgba(4,120,87,.03));
    box-shadow: 0 8px 24px rgba(16,185,129,.18);
    transform: translateY(-3px);
}
.btn-step:hover::before, .btn-step.selected::before { transform: scaleX(1); }

.poli-icon-wrap {
    width: 52px; height: 52px;
    background: linear-gradient(135deg,rgba(16,185,129,.12),rgba(4,120,87,.08));
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem;
    color: var(--medical-dark-green);
    transition: all .25s;
}
.btn-step:hover .poli-icon-wrap { background: linear-gradient(135deg,var(--medical-green),var(--medical-dark-green)); color:#fff; }

.poli-nama { font-size: 1rem; color: var(--medical-text); }
.btn-step:hover .poli-nama { color: var(--medical-dark-green); }

.poli-arrow {
    position: absolute; right: 16px; top: 50%; transform: translateY(-50%);
    width: 28px; height: 28px;
    background: rgba(16,185,129,.08);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: var(--medical-green);
    font-size: .8rem;
    transition: all .25s;
}
.btn-step:hover .poli-arrow { background: var(--medical-green); color: #fff; }

/* ── Doctor cards (Step 2) ──────────────────────────────── */
.btn-dokter-select {
    background: rgba(255,255,255,0.9);
    border: 2px solid #e5e7eb;
    border-radius: 14px;
    padding: 20px 16px;
    width: 100%;
    text-align: left;
    cursor: pointer;
    transition: all .25s;
    position: relative;
}
.btn-dokter-select:hover, .btn-dokter-select.selected {
    border-color: var(--medical-green);
    background: linear-gradient(135deg,rgba(16,185,129,.05),rgba(4,120,87,.03));
    box-shadow: 0 6px 20px rgba(16,185,129,.15);
    transform: translateY(-2px);
}
.dokter-avatar {
    width: 44px; height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg,rgba(16,185,129,.12),rgba(4,120,87,.08));
    display: flex; align-items: center; justify-content: center;
    color: var(--medical-dark-green);
    font-size: 1.1rem;
    margin-bottom: 10px;
    transition: all .25s;
}
.btn-dokter-select:hover .dokter-avatar {
    background: linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));
    color: #fff;
}

/* ── Layanan radio cards ──────────────────────────────────── */
.layanan-option { cursor: pointer; }
.layanan-option input[type="radio"] { display: none; }
.layanan-card {
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    padding: 18px;
    text-align: center;
    transition: all .2s;
    background: #fff;
}
.layanan-card i { font-size: 1.5rem; }
.layanan-option:hover .layanan-card {
    border-color: var(--medical-green);
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(16,185,129,.15);
}
.layanan-option input[type="radio"]:checked + .layanan-card {
    border-color: var(--medical-green);
    background: linear-gradient(135deg,rgba(16,185,129,.08),rgba(4,120,87,.05));
    box-shadow: 0 4px 14px rgba(16,185,129,.2);
}
</style>
@endpush

@push('scripts')
<script>
$(function () {
    /* ==============================================================
       State: simpan pilihan sementara antar step
    ============================================================== */
    const state = { sectionId: null, sectionNama: '', jadwalId: null };

    /* ==============================================================
       Helper: update step indicator
    ============================================================== */
    function setStep(active) {
        [1, 2, 3].forEach(function (n) {
            const $circle = $(`#stepItem${n} .step-circle`);
            const $label  = $(`#stepLabel${n}`);
            const done    = n < active;
            const current = n === active;

            $circle.css({
                background: (done || current)
                    ? 'linear-gradient(135deg,var(--medical-green),var(--medical-dark-green))'
                    : '#e5e7eb',
                color: (done || current) ? '#fff' : '#9ca3af',
            });
            $label.css('color', (done || current) ? 'var(--medical-dark-green)' : '#9ca3af');
        });
        // Connectors
        [1, 2].forEach(function (n) {
            $(`#stepConnector${n}`).css('background', n < active ? 'var(--medical-green)' : '#e5e7eb');
        });
    }

    /* ==============================================================
       STEP 1 → STEP 2: klik poli card
    ============================================================== */
    $(document).on('click', '.btn-poli-select', function () {
        state.sectionId   = $(this).data('section-id');
        state.sectionNama = $(this).data('section-nama');

        $('#formSectionId').val(state.sectionId);
        $('#selectedPoliLabel').text(state.sectionNama);
        $('#summaryPoli').text(state.sectionNama);

        $('#step1').hide();
        $('#step2').show();
        setStep(2);

        fetchDokters(state.sectionId);
    });

    /* ==============================================================
       STEP 2 → STEP 1: "Ganti Poli"
    ============================================================== */
    $('#btnBackToPoli').on('click', function () {
        $('#step2').hide();
        $('#step1').show();
        setStep(1);
        state.sectionId = null;
    });

    /* ==============================================================
       STEP 2 → STEP 3: klik dokter card
    ============================================================== */
    $(document).on('click', '.btn-dokter-select', function () {
        state.jadwalId = $(this).data('jadwal-id');
        const dokter   = $(this).data('dokter');
        const hari     = $(this).data('hari');
        const jam      = $(this).data('jam');

        $('#formJadwalId').val(state.jadwalId);
        $('#summaryDokter').text('dr. ' + dokter);
        $('#summaryJadwal').text(hari + ', ' + jam + ' WIB');

        $('#step2').hide();
        $('#step3').show();
        setStep(3);
    });

    /* ==============================================================
       STEP 3 → STEP 2: "Ganti Jadwal"
    ============================================================== */
    $('#btnBackToDokter').on('click', function () {
        $('#step3').hide();
        $('#step2').show();
        setStep(2);
        state.jadwalId = null;
    });

    /* ==============================================================
       AJAX: Fetch jadwal dokter per section
    ============================================================== */
    function fetchDokters(sectionId) {
        $('#dokterCards').html(
            '<div class="col-12 text-center py-5 text-muted">' +
            '<div class="spinner-border mb-3" style="color:var(--medical-green);" role="status">' +
            '<span class="visually-hidden">Loading...</span></div>' +
            '<p class="mb-0">Memuat jadwal dokter...</p></div>'
        );

        const apiUrl = '{{ url("/pasien/api/jadwals") }}/' + sectionId;

        $.get(apiUrl)
            .done(function (res) {
                if (!res.data || res.data.length === 0) {
                    $('#dokterCards').html(
                        '<div class="col-12"><div class="card card-medical"><div class="card-body text-center text-muted py-5">' +
                        '<i class="fas fa-calendar-times fa-2x mb-3 d-block" style="color:#d1d5db;"></i>' +
                        'Belum ada jadwal dokter aktif untuk poli ini.</div></div></div>'
                    );
                    return;
                }

                let html = '';
                res.data.forEach(function (j) {
                    html +=
                        '<div class="col-md-4 col-sm-6">' +
                        '<button type="button" class="btn-dokter-select"' +
                            ' data-jadwal-id="' + j.id + '"' +
                            ' data-dokter="' + escHtml(j.dokter) + '"' +
                            ' data-hari="' + escHtml(j.hari) + '"' +
                            ' data-jam="' + j.jam_mulai + '–' + j.jam_selesai + '">' +
                            '<div class="dokter-avatar"><i class="fas fa-user-md"></i></div>' +
                            '<strong class="d-block" style="font-size:.95rem;">dr. ' + escHtml(j.dokter) + '</strong>' +
                            '<small class="text-muted d-block mt-1">' +
                                '<i class="fas fa-calendar-day me-1"></i>' + escHtml(j.hari) +
                            '</small>' +
                            '<small class="text-muted d-block">' +
                                '<i class="fas fa-clock me-1"></i>' + j.jam_mulai + ' – ' + j.jam_selesai + ' WIB' +
                            '</small>' +
                            '<small class="d-block mt-2"' +
                                ' style="color:var(--medical-dark-green);font-size:.75rem;background:rgba(16,185,129,.08);padding:3px 10px;border-radius:20px;display:inline-block;">' +
                                'Kuota: ' + j.kuota +
                            '</small>' +
                        '</button>' +
                        '</div>';
                });
                $('#dokterCards').html(html);
            })
            .fail(function () {
                Swal.fire('Gagal', 'Tidak dapat memuat jadwal dokter. Silakan coba lagi.', 'error');
                $('#step2').hide();
                $('#step1').show();
                setStep(1);
            });
    }

    /* ==============================================================
       Tampil / sembunyikan input No. BPJS berdasarkan pilihan layanan
    ============================================================== */
    $(document).on('change', 'input[name="layanan"]', function () {
        if ($(this).val() === 'bpjs') {
            $('#bpjsInputWrap').slideDown(220);
            $('#noBpjs').prop('required', true).focus();
        } else {
            $('#bpjsInputWrap').slideUp(220);
            $('#noBpjs').prop('required', false).val('');
            $('#bpjsCharCount').text('0 / 13').css('color', '#3b82f6');
        }
    });

    /* Counter digit nomor BPJS + validasi visual */
    $(document).on('input', '#noBpjs', function () {
        // Izinkan hanya digit, buang karakter lain
        this.value = this.value.replace(/\D/g, '').slice(0, 13);
        const len  = this.value.length;
        const $ctr = $('#bpjsCharCount');
        $ctr.text(len + ' / 13');
        if (len === 13) {
            $ctr.css('color', '#10b981');     // hijau — sudah lengkap
        } else if (len > 0) {
            $ctr.css('color', '#f59e0b');     // kuning — sedang diketik
        } else {
            $ctr.css('color', '#3b82f6');     // biru — kosong
        }
    });

    /* ==============================================================
       Helper: escape HTML (cegah XSS dari data server)
    ============================================================== */
    function escHtml(str) {
        return $('<span>').text(str).html();
    }
});
</script>
@endpush
