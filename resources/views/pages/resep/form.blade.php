@extends('layouts.app')

@section('title', 'Input Resep Obat')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
            <i class="fas fa-prescription"></i>
        </div>
        <h3 class="page-title">Input Resep Obat</h3>
    </div>

    <div class="card card-medical">
        <div class="card-header">
            EMR Pasien: <strong>{{ $rekamMedis->pasien->nama ?? '-' }}</strong>
            ({{ $rekamMedis->tanggal->format('d M Y') }})
        </div>
        <div class="card-body">
            <form action="{{ route('dokter.resep.store') }}" method="POST" class="ajax-form">
                @csrf
                <input type="hidden" name="rekam_medis_id" value="{{ $rekamMedis->id }}">

                <div id="resepItemsContainer"></div>

                <button type="button" class="btn btn-sm btn-outline-success" id="btnAddItem">
                    <i class="fas fa-plus me-1"></i>Tambah Item Obat
                </button>

                <div class="mt-3">
                    <label class="form-label fw-bold">Catatan untuk Apoteker</label>
                    <textarea name="catatan" rows="2" class="form-control"></textarea>
                </div>

                <div class="text-end mt-4">
                    <a href="{{ route('dokter.rekam-medis.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-medical">
                        <i class="fas fa-paper-plane me-1"></i>Kirim ke Apoteker
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        let idx = 0;

        const obatOpts = `
            <option value="">-- Pilih Obat --</option>
            @foreach($obats as $o)
                <option value="{{ $o->id }}">{{ $o->nama_obat }} (Stok: {{ $o->stok }})</option>
            @endforeach
        `;

        $('#btnAddItem').on('click', function () {
            $('#resepItemsContainer').append(`
                <div class="row g-2 mb-2 resep-row p-2 rounded-3" style="background:rgba(16,185,129,0.03);border:1px solid rgba(16,185,129,0.1);">
                    <div class="col-md-5">
                        <select name="items[${idx}][obat_id]" class="form-select" required>${obatOpts}</select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="items[${idx}][jumlah]" min="1" placeholder="Jumlah" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="items[${idx}][aturan]" placeholder="Aturan pakai" class="form-control" required>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn-action btn-action-delete btn-remove w-100" style="height:100%;"><i class="fas fa-times"></i></button>
                    </div>
                </div>
            `);
            idx++;
        });

        $(document).on('click', '.btn-remove', function () {
            $(this).closest('.resep-row').remove();
        });

        // Trigger first item agar form tidak kosong
        $('#btnAddItem').click();
    });
</script>
@endpush
