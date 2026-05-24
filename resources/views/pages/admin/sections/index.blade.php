@extends('layouts.app')

@section('title', 'Manajemen Poliklinik')

@section('content')
    {{-- ── Page Header ─────────────────────────────────────────────── --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
                <i class="fas fa-clinic-medical"></i>
            </div>
            <div>
                <h3 class="page-title mb-0">Manajemen Poliklinik</h3>
                <small class="text-muted">Master data poli klinik dan kode antrian</small>
            </div>
        </div>
        <button type="button" class="btn btn-medical" data-bs-toggle="modal" data-bs-target="#modalSection">
            <i class="fas fa-plus me-1"></i> Tambah Poli
        </button>
    </div>

    {{-- ── Ringkasan Statistik ─────────────────────────────────────── --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(16,185,129,0.1);color:var(--medical-green);">
                        <i class="fas fa-clinic-medical"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ $sections->count() }}</div>
                        <div class="stat-label">Total Poli</div>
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
                        <div class="stat-value">{{ $sections->where('aktif', true)->count() }}</div>
                        <div class="stat-label">Aktif</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(239,68,68,0.1);color:#ef4444;">
                        <i class="fas fa-pause-circle"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ $sections->where('aktif', false)->count() }}</div>
                        <div class="stat-label">Nonaktif</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(59,130,246,0.1);color:#3b82f6;">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ $sections->sum('jadwal_dokters_count') }}</div>
                        <div class="stat-label">Total Jadwal</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Tabel Data ───────────────────────────────────────────────── --}}
    <div class="card card-medical">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table align-middle">
                    <thead>
                        <tr>
                            <th style="width:40px;">#</th>
                            <th>Nama Poliklinik</th>
                            <th style="width:120px;">Kode Antrian</th>
                            <th>Icon</th>
                            <th>Keterangan</th>
                            <th class="text-center" style="width:80px;">Urutan</th>
                            <th class="text-center" style="width:90px;">Jadwal</th>
                            <th class="text-center" style="width:90px;">Status</th>
                            <th class="text-center" style="width:100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sections as $i => $s)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($s->icon)
                                            <div style="width:32px;height:32px;background:rgba(16,185,129,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--medical-dark-green);font-size:.9rem;flex-shrink:0;">
                                                <i class="{{ $s->icon }}"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <strong>{{ $s->nama }}</strong>
                                            <br>
                                            <code style="font-size:.75rem;color:#6b7280;">{{ $s->slug }}</code>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge" style="background:rgba(16,185,129,0.12);color:#047857;border:1px solid rgba(16,185,129,0.25);font-size:.85rem;letter-spacing:.05em;">
                                        {{ $s->kode_antrian }}
                                    </span>
                                </td>
                                <td>
                                    @if($s->icon)
                                        <code style="font-size:.8rem;color:#6b7280;">{{ $s->icon }}</code>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span style="font-size:.85rem;color:#6b7280;">
                                        {{ \Illuminate\Support\Str::limit($s->keterangan ?? '—', 45) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge" style="background:rgba(107,114,128,0.1);color:#374151;border:1px solid rgba(107,114,128,0.2);">
                                        {{ $s->urutan }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.jadwals.index', ['section' => $s->id]) }}"
                                       class="badge text-decoration-none"
                                       style="background:rgba(59,130,246,0.1);color:#1d4ed8;border:1px solid rgba(59,130,246,0.2);"
                                       title="Lihat jadwal di poli ini">
                                        {{ $s->jadwal_dokters_count }}
                                        <i class="fas fa-external-link-alt ms-1" style="font-size:.6rem;"></i>
                                    </a>
                                </td>
                                <td class="text-center">
                                    @if($s->aktif)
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
                                        <button class="btn-action btn-action-edit btn-edit-section"
                                                title="Edit poliklinik"
                                                data-id="{{ $s->id }}"
                                                data-nama="{{ $s->nama }}"
                                                data-kode="{{ $s->kode_antrian }}"
                                                data-icon="{{ $s->icon }}"
                                                data-keterangan="{{ $s->keterangan }}"
                                                data-aktif="{{ $s->aktif ? '1' : '0' }}"
                                                data-urutan="{{ $s->urutan }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-action btn-action-delete btn-confirm-delete"
                                                title="Hapus poliklinik"
                                                data-url="{{ route('admin.sections.destroy', $s->id) }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-5">
                                    <i class="fas fa-clinic-medical fa-2x mb-2 d-block" style="opacity:.3;"></i>
                                    Belum ada data poliklinik. Klik <strong>Tambah Poli</strong> untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

{{-- ── Modal Form Tambah / Edit Poliklinik ────────────────────────── --}}
@push('modals')
<div class="modal fade" id="modalSection" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formSection" action="{{ route('admin.sections.store') }}" method="POST" class="ajax-form">
                @csrf
                <input type="hidden" name="_method" id="sectionMethod" value="POST">

                <div class="modal-header">
                    <h5 class="modal-title" id="sectionModalTitle">
                        <i class="fas fa-plus-circle me-2" style="color:var(--medical-green);"></i>Tambah Poliklinik Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        {{-- Nama Poli --}}
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Nama Poliklinik <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="sNama" class="form-control"
                                   required maxlength="100" placeholder="Contoh: Poli Klinik Umum">
                            <div class="form-text text-muted">Slug URL akan digenerate otomatis dari nama.</div>
                        </div>

                        {{-- Kode Antrian --}}
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Kode Antrian <span class="text-danger">*</span></label>
                            <input type="text" name="kode_antrian" id="sKode" class="form-control text-uppercase"
                                   required maxlength="5" placeholder="A / B / GG"
                                   style="letter-spacing:.12em;font-weight:700;font-size:1rem;">
                            <div class="form-text text-muted">Maks. 5 karakter. Contoh: A → A001, A002</div>
                        </div>

                        {{-- Icon FontAwesome --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Icon FontAwesome</label>
                            <div class="input-group">
                                <span class="input-group-text" id="iconPreview" style="min-width:42px;justify-content:center;background:rgba(16,185,129,0.08);">
                                    <i id="iconPreviewEl" class="fas fa-clinic-medical" style="color:var(--medical-green);"></i>
                                </span>
                                <input type="text" name="icon" id="sIcon" class="form-control"
                                       maxlength="50" placeholder="fas fa-stethoscope">
                            </div>
                            <div class="form-text text-muted">
                                Kosongkan jika tidak pakai ikon.
                                <a href="https://fontawesome.com/icons" target="_blank" class="text-decoration-none" style="color:var(--medical-green);">
                                    <i class="fas fa-external-link-alt me-1"></i>Cari ikon FA
                                </a>
                            </div>
                        </div>

                        {{-- Urutan Tampil --}}
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Urutan Tampil</label>
                            <input type="number" name="urutan" id="sUrutan" class="form-control"
                                   min="0" value="0" placeholder="0">
                            <div class="form-text text-muted">Angka kecil = tampil lebih awal.</div>
                        </div>

                        {{-- Status Aktif --}}
                        <div class="col-md-3 d-flex align-items-end pb-1">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch"
                                       name="aktif" id="sAktif" value="1" checked>
                                <label class="form-check-label fw-bold" for="sAktif">Aktif</label>
                                <div class="form-text text-muted">Poli aktif tampil di form reservasi.</div>
                            </div>
                        </div>

                        {{-- Keterangan --}}
                        <div class="col-12">
                            <label class="form-label fw-bold">Keterangan / Deskripsi</label>
                            <textarea name="keterangan" id="sKeterangan" rows="3" class="form-control"
                                      maxlength="500" placeholder="Layanan yang tersedia di poliklinik ini..."></textarea>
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

@push('scripts')
<script>
$(document).ready(function () {

    // ── Live preview ikon FontAwesome ──────────────────────────────
    $('#sIcon').on('input', function () {
        const cls = $(this).val().trim();
        const $el  = $('#iconPreviewEl');
        if (cls) {
            // Ganti semua class lama dengan class baru dari input
            $el.attr('class', cls);
        } else {
            $el.attr('class', 'fas fa-clinic-medical');
        }
    });

    // ── Auto-uppercase kode antrian ────────────────────────────────
    $('#sKode').on('input', function () {
        this.value = this.value.toUpperCase();
    });

    // ── Buka modal EDIT ────────────────────────────────────────────
    $(document).on('click', '.btn-edit-section', function () {
        const d = $(this).data();

        $('#sectionModalTitle').html(
            '<i class="fas fa-edit me-2" style="color:var(--medical-green);"></i>Edit Poliklinik'
        );
        $('#sectionMethod').val('PUT');
        $('#formSection').attr('action', '{{ url("admin/sections") }}/' + d.id);

        $('#sNama').val(d.nama);
        $('#sKode').val(d.kode);
        $('#sIcon').val(d.icon || '');
        $('#iconPreviewEl').attr('class', d.icon || 'fas fa-clinic-medical');
        $('#sUrutan').val(d.urutan);
        $('#sKeterangan').val(d.keterangan || '');
        $('#sAktif').prop('checked', d.aktif == '1');

        new bootstrap.Modal(document.getElementById('modalSection')).show();
    });

    // ── Reset form saat modal ditutup ──────────────────────────────
    $('#modalSection').on('hidden.bs.modal', function () {
        $('#sectionModalTitle').html(
            '<i class="fas fa-plus-circle me-2" style="color:var(--medical-green);"></i>Tambah Poliklinik Baru'
        );
        $('#sectionMethod').val('POST');
        $('#formSection').attr('action', '{{ route("admin.sections.store") }}');
        $('#formSection')[0].reset();
        $('#iconPreviewEl').attr('class', 'fas fa-clinic-medical');
        $('#sAktif').prop('checked', true);
        $('#sUrutan').val(0);
    });
});
</script>
@endpush
