@extends('layouts.app')

@section('title', 'Jadwal Praktik Dokter')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="page-icon" style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
                <i class="fas fa-calendar-check"></i>
            </div>
            <h3 class="page-title">Jadwal Praktik Saya</h3>
        </div>
        <button type="button" class="btn btn-medical" data-bs-toggle="modal" data-bs-target="#modalJadwal">
            <i class="fas fa-plus me-1"></i> Tambah Jadwal
        </button>
    </div>

    <div class="card card-medical">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table align-middle">
                    <thead>
                        <tr>
                            <th>#</th><th>Hari</th><th>Jam Mulai</th><th>Jam Selesai</th>
                            <th class="text-center">Kuota</th><th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwals as $i => $j)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td><strong>{{ $j->hari }}</strong></td>
                                <td>{{ \Illuminate\Support\Str::substr($j->jam_mulai, 0, 5) }}</td>
                                <td>{{ \Illuminate\Support\Str::substr($j->jam_selesai, 0, 5) }}</td>
                                <td class="text-center">{{ $j->kuota }}</td>
                                <td class="text-center">
                                    @if($j->aktif)
                                        <span class="badge" style="background:rgba(16,185,129,0.1);color:#047857;border:1px solid rgba(16,185,129,0.2);">Aktif</span>
                                    @else
                                        <span class="badge" style="background:rgba(107,114,128,0.1);color:#4b5563;border:1px solid rgba(107,114,128,0.2);">Non-aktif</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button class="btn-action btn-action-delete btn-confirm-delete"
                                            data-url="{{ route('dokter.jadwal.destroy', $j->id) }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada jadwal praktik.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('modals')
    <div class="modal fade" id="modalJadwal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('dokter.jadwal.store') }}" method="POST" class="ajax-form">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-plus me-2" style="color:var(--medical-green);"></i>Tambah Jadwal</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Hari</label>
                            <select name="hari" class="form-select" required>
                                @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $h)
                                    <option value="{{ $h }}">{{ $h }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label fw-bold">Jam Mulai</label>
                                <input type="time" name="jam_mulai" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold">Jam Selesai</label>
                                <input type="time" name="jam_selesai" class="form-control" required>
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="form-label fw-bold">Kuota</label>
                            <input type="number" name="kuota" min="1" max="100" value="10" class="form-control" required>
                        </div>
                        <div class="form-check mt-3">
                            <input type="checkbox" name="aktif" value="1" checked class="form-check-input" id="aktif" style="border-color:var(--medical-green);">
                            <label class="form-check-label" for="aktif">Jadwal aktif</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-medical">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endpush
@endsection
