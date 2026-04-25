{{--
    Form modal: Surat Keterangan Sakit
    Dirender oleh DokumenController@form via AJAX.
    Variables: $pasien, $mdokumen, $record (null saat create, filled saat edit)
--}}

@php
    $isEdit = !is_null($record);
    $url = $isEdit
        ? route('dokter.pasien.dokumen.update', [$pasien->id, $record->dokumenPasien->id ?? 0])
        : route('dokter.pasien.dokumen.store', [$pasien->id, $mdokumen->slug]);
@endphp

<div class="modal-header" style="background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green)); color: white; border-radius: 14px 14px 0 0;">
    <h5 class="modal-title">
        <i class="fas fa-file-medical-alt me-2"></i>{{ $mdokumen->nama }}
    </h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<form action="{{ $url }}" method="POST" class="ajax-form">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="modal-body" style="padding: 24px;">
        {{-- Info pasien (read-only) --}}
        <div class="alert alert-info mb-3" style="background: #eff6ff; border-color: #bfdbfe;">
            <div class="row small">
                <div class="col-md-6">
                    <strong>Pasien:</strong> {{ strtoupper($pasien->nama) }}
                </div>
                <div class="col-md-6">
                    <strong>Jenis Kelamin:</strong> {{ $pasien->jenis_kelamin }}
                </div>
                <div class="col-md-6">
                    <strong>Tanggal Lahir:</strong>
                    {{ $pasien->tanggal_lahir ? \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('d/m/Y') : '-' }}
                </div>
                <div class="col-md-6">
                    <strong>No. Telp:</strong> {{ $pasien->no_telp ?? '-' }}
                </div>
            </div>
        </div>

        @if($isEdit)
            <div class="mb-3">
                <label class="form-label fw-bold">Nomor Surat</label>
                <input type="text" class="form-control" value="{{ $record->no_surat }}" disabled>
            </div>
        @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Tanggal Mulai Istirahat <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_mulai" class="form-control"
                       value="{{ $record?->tanggal_mulai?->format('Y-m-d') ?? now()->toDateString() }}" required {{$isView ? 'disabled' : '' }}>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Tanggal Selesai <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_selesai" class="form-control"
                       value="{{ $record?->tanggal_selesai?->format('Y-m-d') ?? now()->addDays(2)->toDateString() }}" required {{$isView ? 'disabled' : '' }}>
            </div>
        </div>

        <div class="mt-3">
            <label class="form-label fw-bold">Diagnosa <span class="text-danger">*</span></label>
            <textarea name="diagnosa" class="form-control" rows="3" required
                      placeholder="Contoh: ISPA akut dengan demam dan batuk produktif" {{$isView ? 'disabled' : '' }}>{{ $record?->diagnosa ?? '' }}</textarea>
        </div>

        <div class="mt-3">
            <label class="form-label fw-bold">Keterangan Tambahan</label>
            <textarea name="keterangan" class="form-control" rows="2"
                      placeholder="Catatan tambahan (opsional)" {{$isView ? 'disabled' : '' }}>{{ $record?->keterangan ?? '' }}</textarea>
        </div>

        <div class="alert alert-light border mt-3 small">
            <i class="fas fa-info-circle text-primary me-1"></i>
            Lama istirahat akan dihitung otomatis dari selisih tanggal mulai & selesai.
            Nomor surat juga akan di-generate otomatis: <code>SKS/YYYYMM/NNNN</code>.
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{$isView ? 'Tutup' : 'Batal' }}</button>
        @if(!$isView)
        <button type="submit" class="btn btn-medical">
            <i class="fas fa-save me-1"></i>{{ $isEdit ? 'Update' : 'Simpan' }}
        </button>
        @endif
    </div>

</form>
