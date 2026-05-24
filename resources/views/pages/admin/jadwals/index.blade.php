@extends('layouts.app')

@section('title', 'Jadwal Dokter')

@section('content')
    {{-- ── Page Header ─────────────────────────────────────────────── --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div>
                <h3 class="page-title mb-0">Jadwal Dokter</h3>
                <small class="text-muted">Atur jadwal praktik dan penugasan poli dokter</small>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.sections.index') }}" class="btn btn-outline-success">
                <i class="fas fa-clinic-medical me-1"></i> Kelola Poli
            </a>
            <button type="button" class="btn btn-medical" data-bs-toggle="modal" data-bs-target="#modalJadwal">
                <i class="fas fa-plus me-1"></i> Tambah Jadwal
            </button>
        </div>
    </div>

    {{-- ── Ringkasan Statistik ─────────────────────────────────────── --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(16,185,129,0.1);color:var(--medical-green);">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ $jadwals->count() }}</div>
                        <div class="stat-label">Total Jadwal</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(16,185,129,0.1);color:var(--medical-green);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ $jadwals->where('aktif', true)->count() }}</div>
                        <div class="stat-label">Aktif</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(59,130,246,0.1);color:#3b82f6;">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ $dokters->count() }}</div>
                        <div class="stat-label">Dokter</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(139,92,246,0.1);color:#8b5cf6;">
                        <i class="fas fa-clinic-medical"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ $sections->count() }}</div>
                        <div class="stat-label">Poli Aktif</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Peringatan: belum ada dokter atau poli --}}
    @if($dokters->isEmpty())
        <div class="alert d-flex align-items-center gap-3 mb-4"
             style="background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.3);border-radius:12px;">
            <i class="fas fa-exclamation-triangle" style="color:#d97706;font-size:1.2rem;flex-shrink:0;"></i>
            <div>
                <strong style="color:#92400e;">Belum ada akun dokter.</strong>
                <span class="text-muted ms-1">Tambahkan user dengan role <em>dokter</em> terlebih dahulu di menu
                    <a href="{{ route('admin.users.index') }}" class="fw-bold" style="color:var(--medical-dark-green);">Manajemen User</a>.
                </span>
            </div>
        </div>
    @endif

    @if($sections->isEmpty())
        <div class="alert d-flex align-items-center gap-3 mb-4"
             style="background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.3);border-radius:12px;">
            <i class="fas fa-exclamation-triangle" style="color:#d97706;font-size:1.2rem;flex-shrink:0;"></i>
            <div>
                <strong style="color:#92400e;">Belum ada poliklinik aktif.</strong>
                <span class="text-muted ms-1">Buat poliklinik terlebih dahulu di menu
                    <a href="{{ route('admin.sections.index') }}" class="fw-bold" style="color:var(--medical-dark-green);">Manajemen Poli</a>.
                </span>
            </div>
        </div>
    @endif

    {{-- ── Tabel Data Jadwal ────────────────────────────────────────── --}}
    <div class="card card-medical">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table align-middle">
                    <thead>
                        <tr>
                            <th style="width:40px;">#</th>
                            <th>Dokter</th>
                            <th>Poliklinik</th>
                            <th>Hari</th>
                            <th>Jam Praktik</th>
                            <th class="text-center" style="width:80px;">Kuota</th>
                            <th class="text-center" style="width:90px;">Status</th>
                            <th class="text-center" style="width:100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwals as $i => $j)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:32px;height:32px;background:rgba(59,130,246,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#3b82f6;font-size:.8rem;flex-shrink:0;">
                                            <i class="fas fa-user-md"></i>
                                        </div>
                                        <div>
                                            <strong>dr. {{ $j->dokter?->name ?? '(Akun dihapus)' }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($j->section)
                                        <span class="badge"
                                              style="background:rgba(16,185,129,0.1);color:#047857;border:1px solid rgba(16,185,129,0.2);">
                                            @if($j->section->icon)
                                                <i class="{{ $j->section->icon }} me-1"></i>
                                            @else
                                                <i class="fas fa-clinic-medical me-1"></i>
                                            @endif
                                            {{ $j->section->nama }}
                                        </span>
                                    @else
                                        <span class="badge" style="background:rgba(239,68,68,0.1);color:#dc2626;border:1px solid rgba(239,68,68,0.2);">
                                            <i class="fas fa-unlink me-1"></i>Tanpa Poli
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $hariBadge = [
                                            'Senin'  => '#3b82f6', 'Selasa' => '#8b5cf6',
                                            'Rabu'   => '#06b6d4', 'Kamis'  => '#f59e0b',
                                            'Jumat'  => '#10b981', 'Sabtu'  => '#f97316',
                                            'Minggu' => '#ef4444',
                                        ];
                                        $warna = $hariBadge[$j->hari] ?? '#6b7280';
                                    @endphp
                                    <span class="badge"
                                          style="background:{{ $warna }}1a;color:{{ $warna }};border:1px solid {{ $warna }}40;">
                                        {{ $j->hari }}
                                    </span>
                                </td>
                                <td>
                                    <i class="fas fa-clock me-1" style="color:var(--medical-green);font-size:.85rem;"></i>
                                    <span style="font-weight:600;font-size:.9rem;">
                                        {{ substr($j->jam_mulai, 0, 5) }} – {{ substr($j->jam_selesai, 0, 5) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge" style="background:rgba(59,130,246,0.1);color:#1d4ed8;border:1px solid rgba(59,130,246,0.2);">
                                        {{ $j->kuota }} pasien
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($j->aktif)
                                        <span class="badge" style="background:rgba(16,185,129,0.1);color:#047857;border:1px solid rgba(16,185,129,0.2);">
                                            <i class="fas fa-circle me-1" style="font-size:.45rem;"></i>Aktif
                                        </span>
                                    @else
                                        <span class="badge" style="background:rgba(239,68,68,0.1);color:#dc2626;border:1px solid rgba(239,68,68,0.2);">
                                            <i class="fas fa-circle me-1" style="font-size:.45rem;"></i>Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <button class="btn-action btn-action-edit btn-edit-jadwal"
                                                title="Edit jadwal"
                                                data-id="{{ $j->id }}"
                                                data-dokterId="{{ $j->dokter_id }}"
                                                data-sectionId="{{ $j->section_id }}"
                                                data-hari="{{ $j->hari }}"
                                                data-jamMulai="{{ substr($j->jam_mulai, 0, 5) }}"
                                                data-jamSelesai="{{ substr($j->jam_selesai, 0, 5) }}"
                                                data-kuota="{{ $j->kuota }}"
                                                data-aktif="{{ $j->aktif ? '1' : '0' }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-action btn-action-delete btn-confirm-delete"
                                                title="Hapus jadwal"
                                                data-url="{{ route('admin.jadwals.destroy', $j->id) }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="fas fa-calendar-times fa-2x mb-2 d-block" style="opacity:.3;"></i>
                                    Belum ada jadwal dokter. Klik <strong>Tambah Jadwal</strong> untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

{{-- ── Modal Form Tambah / Edit Jadwal ─────────────────────────────── --}}
@push('modals')
<div class="modal fade" id="modalJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formJadwal" action="{{ route('admin.jadwals.store') }}" method="POST" class="ajax-form">
                @csrf
                <input type="hidden" name="_method" id="jadwalMethod" value="POST">

                <div class="modal-header">
                    <h5 class="modal-title" id="jadwalModalTitle">
                        <i class="fas fa-calendar-plus me-2" style="color:var(--medical-green);"></i>Tambah Jadwal Dokter
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        {{-- Pilih Dokter --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Dokter <span class="text-danger">*</span></label>
                            <select name="dokter_id" id="jDokterId" class="form-select" required>
                                <option value="">— Pilih Dokter —</option>
                                @foreach($dokters as $d)
                                    <option value="{{ $d->id }}">dr. {{ $d->name }}</option>
                                @endforeach
                            </select>
                            @if($dokters->isEmpty())
                                <div class="form-text" style="color:#d97706;">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    Belum ada akun dokter.
                                    <a href="{{ route('admin.users.index') }}" style="color:var(--medical-dark-green);">Tambahkan dahulu →</a>
                                </div>
                            @endif
                        </div>

                        {{-- Pilih Poli --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Poliklinik <span class="text-danger">*</span></label>
                            <select name="section_id" id="jSectionId" class="form-select" required>
                                <option value="">— Pilih Poli —</option>
                                @foreach($sections as $s)
                                    <option value="{{ $s->id }}">
                                        {{ $s->nama }}
                                        <span style="color:#6b7280;">({{ $s->kode_antrian }})</span>
                                    </option>
                                @endforeach
                            </select>
                            @if($sections->isEmpty())
                                <div class="form-text" style="color:#d97706;">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    Belum ada poli aktif.
                                    <a href="{{ route('admin.sections.index') }}" style="color:var(--medical-dark-green);">Tambahkan dahulu →</a>
                                </div>
                            @endif
                        </div>

                        {{-- Hari Praktik --}}
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Hari Praktik <span class="text-danger">*</span></label>
                            <select name="hari" id="jHari" class="form-select" required>
                                <option value="">— Pilih Hari —</option>
                                @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                                    <option value="{{ $hari }}">{{ $hari }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Jam Mulai --}}
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Jam Mulai <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-clock" style="color:var(--medical-green);"></i></span>
                                <input type="time" name="jam_mulai" id="jJamMulai" class="form-control" required>
                            </div>
                        </div>

                        {{-- Jam Selesai --}}
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Jam Selesai <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-clock" style="color:#ef4444;"></i></span>
                                <input type="time" name="jam_selesai" id="jJamSelesai" class="form-control" required>
                            </div>
                        </div>

                        {{-- Kuota --}}
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Kuota Harian <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="kuota" id="jKuota" class="form-control"
                                       min="1" max="200" value="10" required>
                                <span class="input-group-text">pasien/hari</span>
                            </div>
                        </div>

                        {{-- Status Aktif --}}
                        <div class="col-md-4 d-flex align-items-end pb-1">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch"
                                       name="aktif" id="jAktif" value="1" checked>
                                <label class="form-check-label fw-bold" for="jAktif">Jadwal Aktif</label>
                                <div class="form-text text-muted">Jadwal aktif terlihat oleh pasien.</div>
                            </div>
                        </div>

                        {{-- Info ringkas --}}
                        <div class="col-12">
                            <div id="jadwalPreview" class="d-none p-3 rounded-3" style="background:rgba(16,185,129,0.06);border:1px solid rgba(16,185,129,0.2);">
                                <small class="text-muted fw-bold">Pratinjau jadwal:</small>
                                <div id="jadwalPreviewText" class="fw-bold" style="color:var(--medical-dark-green);margin-top:4px;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-medical">
                        <i class="fas fa-save me-1"></i>Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
$(document).ready(function () {

    // ── Pratinjau ringkasan jadwal (update live) ───────────────────
    function updatePreview() {
        const dokterOpt  = $('#jDokterId option:selected').text().trim();
        const sectionOpt = $('#jSectionId option:selected').text().trim();
        const hari       = $('#jHari').val();
        const mulai      = $('#jJamMulai').val();
        const selesai    = $('#jJamSelesai').val();
        const kuota      = $('#jKuota').val();

        if (dokterOpt && sectionOpt && hari && mulai && selesai) {
            const txt = `${dokterOpt} · ${sectionOpt} · ${hari} ${mulai}–${selesai} · Kuota: ${kuota} pasien/hari`;
            $('#jadwalPreviewText').text(txt);
            $('#jadwalPreview').removeClass('d-none');
        } else {
            $('#jadwalPreview').addClass('d-none');
        }
    }

    $('#jDokterId, #jSectionId, #jHari, #jJamMulai, #jJamSelesai, #jKuota').on('change input', updatePreview);

    // ── Buka modal EDIT ────────────────────────────────────────────
    $(document).on('click', '.btn-edit-jadwal', function () {
        const d = $(this).data();

        $('#jadwalModalTitle').html(
            '<i class="fas fa-calendar-edit me-2" style="color:var(--medical-green);"></i>Edit Jadwal Dokter'
        );
        $('#jadwalMethod').val('PUT');
        $('#formJadwal').attr('action', '{{ url("admin/jadwals") }}/' + d.id);

        $('#jDokterId').val(d.dokterid);
        $('#jSectionId').val(d.sectionid);
        $('#jHari').val(d.hari);
        $('#jJamMulai').val(d.jammulai);
        $('#jJamSelesai').val(d.jamselesai);
        $('#jKuota').val(d.kuota);
        $('#jAktif').prop('checked', d.aktif == '1');

        updatePreview();
        new bootstrap.Modal(document.getElementById('modalJadwal')).show();
    });

    // ── Reset form saat modal ditutup ──────────────────────────────
    $('#modalJadwal').on('hidden.bs.modal', function () {
        $('#jadwalModalTitle').html(
            '<i class="fas fa-calendar-plus me-2" style="color:var(--medical-green);"></i>Tambah Jadwal Dokter'
        );
        $('#jadwalMethod').val('POST');
        $('#formJadwal').attr('action', '{{ route("admin.jadwals.store") }}');
        $('#formJadwal')[0].reset();
        $('#jAktif').prop('checked', true);
        $('#jKuota').val(10);
        $('#jadwalPreview').addClass('d-none');
    });
});
</script>
@endpush
