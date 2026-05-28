@extends('layouts.app')

@section('title', 'Manajemen Reservasi')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
            <i class="fas fa-book-medical"></i>
        </div>
        <h3 class="page-title">Manajemen Reservasi Pasien</h3>
    </div>

    {{-- Stat cards --}}
    <div class="row g-3 mb-4">
        @php
            $cards = [
                ['Total Reservasi', $stats['total'], 'list', '#6b7280'],
                ['Menunggu',        $stats['menunggu'], 'clock', '#f59e0b'],
                ['Selesai',         $stats['selesai'], 'check-circle', '#10b981'],
                ['Batal',           $stats['batal'], 'times-circle', '#ef4444'],
            ];
        @endphp
        @foreach($cards as [$label, $val, $icon, $color])
            <div class="col-md-3">
                <div class="stat-card p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon" style="background: {{ $color }}1a; color: {{ $color }}">
                            <i class="fas fa-{{ $icon }}"></i>
                        </div>
                        <div>
                            <div class="stat-value">{{ $val }}</div>
                            <div class="stat-label">{{ $label }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Filter bar --}}
    <div class="card card-medical mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua status</option>
                        <option value="menunggu" @selected(request('status')==='menunggu')>Menunggu</option>
                        <option value="selesai"  @selected(request('status')==='selesai')>Selesai</option>
                        <option value="batal"    @selected(request('status')==='batal')>Batal</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Poli</label>
                    <select name="section_id" class="form-select form-select-sm">
                        <option value="">Semua poli</option>
                        @foreach($sections as $s)
                            <option value="{{ $s->id }}" @selected(request('section_id') == $s->id)>{{ $s->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-medical btn-sm flex-fill"><i class="fas fa-filter me-1"></i>Filter</button>
                    <a href="{{ route('admin.reservasi.index') }}" class="btn btn-light border btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card card-medical">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>No. Antrian</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Poli</th>
                            <th>Tgl</th>
                            <th>Layanan</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservasis as $i => $r)
                            <tr>
                                <td>{{ $reservasis->firstItem() + $i }}</td>
                                <td>
                                    @if($r->no_antrian)
                                        <code style="font-weight:700;color:var(--medical-dark-green)">{{ $r->no_antrian }}</code>
                                    @else <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td><strong>{{ strtoupper($r->pasien->nama ?? '-') }}</strong></td>
                                <td>dr. {{ $r->jadwal->dokter->name ?? '-' }}</td>
                                <td>
                                    @if($r->section)
                                        <span class="badge" style="background:rgba(16,185,129,0.1);color:#047857;border:1px solid rgba(16,185,129,0.2);">{{ $r->section->nama }}</span>
                                    @else <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ $r->tanggal_reservasi->format('d/m/Y') }}</td>
                                <td>
                                    @if($r->layanan === 'bpjs')
                                        <span class="badge bg-primary">BPJS</span>
                                        @if($r->no_bpjs)
                                            <br>
                                            <code style="font-size:.72rem;color:#1d4ed8;letter-spacing:.04em;">
                                                {{ $r->no_bpjs }}
                                            </code>
                                        @endif
                                    @else
                                        <span class="badge bg-success">UMUM</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $r->status_badge }}">{{ strtoupper($r->status_label) }}</span>
                                </td>
                                <td class="text-center">
                                    @if(in_array($r->status, ['pending', 'dikonfirmasi']))
                                        <button class="btn btn-sm btn-success btn-set-status"
                                                data-url="{{ route('admin.reservasi.status', $r->id) }}"
                                                data-status="selesai" title="Tandai Selesai">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger btn-set-status"
                                                data-url="{{ route('admin.reservasi.status', $r->id) }}"
                                                data-status="dibatalkan" title="Batalkan">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @else
                                        <span class="text-muted small">final</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada reservasi sesuai filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($reservasis->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted">
                        {{ $reservasis->firstItem() }} - {{ $reservasis->lastItem() }} dari {{ $reservasis->total() }} reservasi
                    </small>
                    {{ $reservasis->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(function () {
    $(document).on('click', '.btn-set-status', function () {
        const url = $(this).data('url');
        const status = $(this).data('status');
        const labels = { selesai: 'Selesai', dibatalkan: 'Batalkan' };

        Swal.fire({
            title: `${labels[status]} reservasi?`,
            text: 'Status reservasi akan di-update.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Batal',
            confirmButtonColor: status === 'dibatalkan' ? '#ef4444' : '#10b981',
        }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({
                url, type: 'POST',
                data: { _token: '{{ csrf_token() }}', status },
            })
            .done(res => Swal.fire('Berhasil', res.message, 'success').then(() => location.reload()))
            .fail(xhr => Swal.fire('Gagal', xhr.responseJSON?.message || 'Error', 'error'));
        });
    });
});
</script>
@endpush
