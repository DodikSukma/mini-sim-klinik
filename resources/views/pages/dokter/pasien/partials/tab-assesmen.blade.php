{{-- Tab Assesmen: list semua formulir yang pernah dibuat untuk pasien --}}

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0" style="color: var(--medical-dark-green); font-weight: 700;">
        <i class="fas fa-folder-open me-2"></i>Daftar Formulir
    </h5>
    <div class="input-group" style="max-width: 300px;">
        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
        <input type="text" class="form-control" placeholder="Cari Dokumen..." id="searchAssesmen">
    </div>
</div>

@forelse($assesmens as $dp)
<div class="form-card" data-nama="{{ strtolower($dp->mdokumen->nama) }}">
    <div class="d-flex justify-content-between align-items-start">
        <div style="flex: 1">
            <a href="#" class="form-name">{{ $dp->mdokumen->nama }}</a>
            <div class="form-meta">
                <i class="fas fa-user-md me-1"></i>Dibuat Oleh: <strong>{{ $dp->user->name }}</strong>
                <span class="mx-2">·</span>
                <span class="badge bg-success bg-opacity-10 text-success">{{ strtoupper($dp->status) }}</span>
            </div>
            <div class="form-meta mt-1">
                <small>
                    Created: {{ $dp->created_at->format('d-m-Y H:i') }}
                    @if($dp->updated_at->gt($dp->created_at))
                    <span class="mx-2">|</span>
                    Updated: {{ $dp->updated_at->format('d-m-Y H:i') }}
                    @endif
                </small>
            </div>
        </div>
        <div class="d-flex gap-1">
            @php
            $cfg = config("dokumen-forms.{$dp->mdokumen->slug}");
            @endphp
            @if(!empty($cfg['printable']))
            <a href="{{ route('dokter.pasien.dokumen.print', [$pasien->id, $dp->id]) }}"
                target="_blank"
                class="btn btn-sm btn-outline-success btn-action" title="Cetak PDF">
                <i class="fas fa-print"></i>
            </a>
            @endif
            <button class="btn btn-sm btn-outline-primary btn-action btn-edit-dokumen"
                data-id="{{ $dp->id }}" data-slug="{{ $dp->mdokumen->slug }}"
                data-referensi="{{ $dp->referensi_id }}" title="Edit">
                <i class="fas fa-edit"></i>
            </button>

            <button class="btn btn-sm btn-outline-info btn-action btn-view-dokumen" data-id="{{ $dp->id }}" data-slug="{{ $dp->mdokumen->slug }}"
                data-referensi="{{ $dp->referensi_id }}" title="View">
                <i class="fas fa-eye" title="View"></i>
            </button>
            <button class="btn btn-sm btn-outline-danger btn-action btn-hapus-dokumen"
                data-url="{{ route('dokter.pasien.dokumen.destroy', [$pasien->id, $dp->id]) }}"
                title="Hapus">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
</div>
@empty
<div class="empty-state">
    <i class="fas fa-folder-open"></i>
    <h6 class="mt-2">Belum ada formulir</h6>
    <p class="small">Klik <strong>Formulir</strong> di sidebar kiri untuk mulai menambahkan.</p>
</div>
@endforelse

@push('scripts')
<script>
    $(function() {
        // Search filter untuk list assesmen (client-side)
        $('#searchAssesmen').on('keyup', function() {
            const q = $(this).val().toLowerCase();
            $('#tabAssesmen .form-card').each(function() {
                const nama = $(this).data('nama') || '';
                $(this).toggle(nama.includes(q));
            });
        });

        // Edit dokumen → load form dengan data existing
        $(document).on('click', '.btn-edit-dokumen', function() {
            const slug = $(this).data('slug');
            const refId = $(this).data('referensi');

            $('#modalFormBody').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-success"></div>
                <p class="mt-3 text-muted">Memuat formulir...</p>
            </div>
        `);
            new bootstrap.Modal('#modalFormDinamis').show();

            $.ajax({
                    url: '{{ route("dokter.pasien.dokumen.form", $pasien->id) }}',
                    type: 'GET',
                    data: {
                        slug,
                        id: refId
                    },
                    headers: {
                        'Accept': 'text/html'
                    },
                })
                .done((html) => $('#modalFormBody').html(html))
                .fail((xhr) => {
                    let msg = xhr.responseJSON?.message || xhr.responseText || 'Unknown error';
                    if (msg.length > 800) msg = msg.substring(0, 800) + '...';
                    $('#modalFormBody').html(`
                <div class="alert alert-danger m-3">
                    <strong>Gagal memuat form (HTTP ${xhr.status})</strong>
                    <hr><small><code style="white-space:pre-wrap;">${$('<div>').text(msg).html()}</code></small>
                </div>
            `);
                });
        });

        $(document).on('click', '.btn-view-dokumen', function() {
            const slug = $(this).data('slug');
            const refId = $(this).data('referensi');
            $('#modalFormBody').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-success"></div>
                <p class="mt-3 text-muted">Memuat formulir...</p>
            </div>
        `);
            new bootstrap.Modal('#modalFormDinamis').show();

            $.ajax({
                    url: '{{ route("dokter.pasien.dokumen.form", $pasien->id) }}',
                    type: 'GET',
                    data: {
                        slug,
                        id: refId,
                        isView: 1
                    },
                    headers: {
                        'Accept': 'text/html'
                    },
                })
                .done((html) => $('#modalFormBody').html(html))
                .fail((xhr) => {
                    let msg = xhr.responseJSON?.message || xhr.responseText || 'Unknown error';
                    if (msg.length > 800) msg = msg.substring(0, 800) + '...';
                    $('#modalFormBody').html(`
                <div class="alert alert-danger m-3">
                    <strong>Gagal memuat form (HTTP ${xhr.status})</strong>
                    <hr><small><code style="white-space:pre-wrap;">${$('<div>').text(msg).html()}</code></small>
                </div>
            `);
                });
        });
    });
</script>
@endpush