{{-- Tab Order Resep: col kiri (input) — col kanan (history) --}}

<div class="split-col">

    {{-- =============== KIRI: FORM ORDER RESEP =============== --}}
    <div class="col-form">
        <h6><i class="fas fa-pen-to-square me-1"></i>Order Resep Baru</h6>

        <form id="formOrderResep" action="{{ route('dokter.pasien.order-resep.store', $pasien->id) }}" method="POST" class="ajax-form">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">Catatan untuk Apoteker</label>
                <textarea name="catatan" class="form-control" rows="2"
                          placeholder="Contoh: urgent, pasien mau dibawa pulang..."></textarea>
            </div>

            <div class="mb-2 d-flex justify-content-between align-items-center">
                <label class="form-label fw-bold mb-0">Daftar Obat</label>
                <button type="button" class="btn btn-sm btn-outline-success" id="btnAddResepItem">
                    <i class="fas fa-plus me-1"></i>Tambah Item
                </button>
            </div>

            <div id="resepItemsContainer">
                {{-- Item resep di-generate via JS --}}
            </div>

            <button type="submit" class="btn btn-medical w-100 mt-2">
                <i class="fas fa-paper-plane me-1"></i>Kirim Order ke Apoteker
            </button>
        </form>
    </div>

    {{-- =============== KANAN: HISTORY RESEP =============== --}}
    <div class="col-history">
        <h6><i class="fas fa-clock-rotate-left me-1"></i>Riwayat Order Resep</h6>

        @forelse($reseps as $r)
            <div class="history-entry" style="border-left-color: #10b981;">
                <div class="entry-meta">
                    <strong>Resep #{{ $r->id }}</strong>
                    <span class="float-end">{{ $r->created_at->format('d-m-Y H:i') }}</span>
                </div>
                <div class="soap-row">
                    <strong>Status:</strong>
                    @php
                        $badgeMap = [
                            'baru' => 'secondary', 'diproses' => 'warning text-dark',
                            'siap' => 'info text-dark', 'diserahkan' => 'success',
                        ];
                        $badge = $badgeMap[$r->status] ?? 'secondary';
                    @endphp
                    <span class="badge bg-{{ $badge }}">{{ strtoupper($r->status) }}</span>
                </div>
                @if($r->rekamMedis && $r->rekamMedis->resepItems->count())
                    <div class="soap-row">
                        <strong>Item Obat:</strong>
                        <ul class="mb-0 ps-3 small">
                            @foreach($r->rekamMedis->resepItems as $item)
                                <li>
                                    {{ $item->obat->nama_obat ?? '-' }}
                                    <em>×{{ $item->jumlah }}</em>
                                    <small class="text-muted">({{ $item->aturan }})</small>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if($r->apoteker)
                    <div class="soap-row">
                        <strong>Apoteker:</strong> {{ $r->apoteker->name }}
                    </div>
                @endif
            </div>
        @empty
            <div class="empty-state">
                <i class="fas fa-prescription-bottle-medical"></i>
                <p class="small mb-0">Belum ada order resep untuk pasien ini.</p>
            </div>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
$(function () {
    // ==========================================================
    // Data obat dikirim dari PasienController (thin view — tidak query DB di Blade)
    // ==========================================================
    const obatList = @json($obats);

    let itemIdx = 0;

    function renderResepItem(idx) {
        let opts = '<option value="">-- Pilih obat --</option>';
        obatList.forEach(o => {
            opts += `<option value="${o.id}">${o.nama_obat} (stok: ${o.stok} ${o.satuan})</option>`;
        });

        return `
        <div class="resep-item-row" data-idx="${idx}">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-bold mb-1">Obat</label>
                    <select name="items[${idx}][obat_id]" class="form-select form-select-sm" required>
                        ${opts}
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold mb-1">Jumlah</label>
                    <input type="number" name="items[${idx}][jumlah]" class="form-control form-control-sm" min="1" value="1" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Aturan Pakai</label>
                    <input type="text" name="items[${idx}][aturan]" class="form-control form-control-sm"
                           placeholder="3x1 setelah makan" required>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-item">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>`;
    }

    // Init: satu item default
    $('#resepItemsContainer').append(renderResepItem(itemIdx++));

    // Tambah item
    $('#btnAddResepItem').on('click', function () {
        $('#resepItemsContainer').append(renderResepItem(itemIdx++));
    });

    // Hapus item (delegasi karena element dynamic)
    $(document).on('click', '.btn-remove-item', function () {
        if ($('.resep-item-row').length > 1) {
            $(this).closest('.resep-item-row').remove();
        } else {
            Swal.fire('Info', 'Minimal 1 item obat harus ada.', 'info');
        }
    });
});
</script>
@endpush
