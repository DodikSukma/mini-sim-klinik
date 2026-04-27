@extends('layouts.app')

@section('title', 'Jadwal Dokter')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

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
                            <th>#</th>
                            <th>Dokter</th>
                            <th>Poli</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th class="text-center">Kuota</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwals as $i => $j)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>dr. {{ $j->dokter->name ?? '-' }}</td>
                                <td>
                                    @if($j->section)
                                        <span class="badge" style="background:rgba(16,185,129,0.1);color:#047857;border:1px solid rgba(16,185,129,0.2);">
                                            <i class="fas fa-clinic-medical me-1"></i>{{ $j->section->nama }}
                                        </span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td><strong>{{ $j->hari }}</strong></td>
                                <td>{{ \Illuminate\Support\Str::substr($j->jam_mulai, 0, 5) }} - {{ \Illuminate\Support\Str::substr($j->jam_selesai, 0, 5) }}</td>
                                <td class="text-center">{{ $j->kuota }}</td>
                                <td class="text-center">
                                    <button class="btn btn-medical btn-sm btn-book"
                                            data-jadwal="{{ $j->id }}"
                                            data-dokter="{{ $j->dokter->name ?? '-' }}"
                                            data-hari="{{ $j->hari }}"
                                            data-section="{{ $j->section_id }}">
                                        <i class="fas fa-calendar-plus me-1"></i>Reservasi
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada jadwal dokter aktif.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('modals')
        <div class="modal fade" id="modalBook" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('pasien.reservasi.store') }}" method="POST" class="ajax-form">
                        @csrf
                        <input type="hidden" name="jadwal_id" id="bookJadwalId">

                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-calendar-plus me-2" style="color:var(--medical-green);"></i>Buat Reservasi
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            {{-- Info dokter --}}
                            <div class="p-3 mb-3 rounded-3" style="background:rgba(6,182,212,0.06);border:1px solid rgba(6,182,212,0.15);">
                                <small class="d-block text-muted">Dokter: <strong id="bookDokter" class="text-dark">-</strong></small>
                                <small class="d-block text-muted">Hari Praktik: <strong id="bookHari" class="text-dark">-</strong></small>
                            </div>

                            {{-- Pilih Poli --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Poli Klinik <span class="text-danger">*</span></label>
                                <select name="section_id" id="bookSection" class="form-select" required>
                                    <option value="">-- Pilih poli --</option>
                                    @foreach($sections as $s)
                                        <option value="{{ $s->id }}">{{ $s->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Pilih Layanan: BPJS / Umum --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Jenis Layanan <span class="text-danger">*</span></label>
                                <div class="d-flex gap-2">
                                    <label class="layanan-option flex-fill">
                                        <input type="radio" name="layanan" value="bpjs" required>
                                        <div class="layanan-card">
                                            <i class="fas fa-id-card-clip text-primary"></i>
                                            <strong class="d-block mt-1">BPJS</strong>
                                            <small class="text-muted">Pakai kartu BPJS</small>
                                        </div>
                                    </label>
                                    <label class="layanan-option flex-fill">
                                        <input type="radio" name="layanan" value="umum" required>
                                        <div class="layanan-card">
                                            <i class="fas fa-money-bill-wave text-success"></i>
                                            <strong class="d-block mt-1">Umum</strong>
                                            <small class="text-muted">Bayar tunai</small>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Tanggal Reservasi <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_reservasi" min="{{ date('Y-m-d') }}" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Catatan / Keluhan Awal</label>
                                <textarea name="catatan" rows="2" class="form-control"
                                          placeholder="Opsional — keluhan singkat..."></textarea>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-medical">
                                <i class="fas fa-arrow-right me-1"></i>Lanjut
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endpush
@endsection

@push('styles')
<style>
    .layanan-option { cursor: pointer; }
    .layanan-option input[type="radio"] { display: none; }
    .layanan-card {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
        transition: all .2s;
        background: #fff;
    }
    .layanan-card i { font-size: 1.4rem; }
    .layanan-option:hover .layanan-card {
        border-color: var(--medical-green);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16,185,129,.15);
    }
    .layanan-option input[type="radio"]:checked + .layanan-card {
        border-color: var(--medical-green);
        background: linear-gradient(135deg, rgba(16,185,129,.08), rgba(4,120,87,.05));
        box-shadow: 0 4px 14px rgba(16,185,129,.2);
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(function () {
        // Init select2 untuk pilih poli (per requirement: harus pakai select2)
        $('#bookSection').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#modalBook'),
            placeholder: '-- Pilih poli --',
            allowClear: false,
        });

        $(document).on('click', '.btn-book', function () {
            const jadwalId = $(this).data('jadwal');
            const sectionId = $(this).data('section');

            $('#bookJadwalId').val(jadwalId);
            $('#bookDokter').text('dr. ' + $(this).data('dokter'));
            $('#bookHari').text($(this).data('hari'));

            // Auto-pilih section sesuai jadwal dokter (kalau ada)
            if (sectionId) {
                $('#bookSection').val(sectionId).trigger('change');
            } else {
                $('#bookSection').val('').trigger('change');
            }

            new bootstrap.Modal(document.getElementById('modalBook')).show();
        });
    });
</script>
@endpush
