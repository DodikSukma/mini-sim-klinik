@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="page-title">Manajemen User</h3>
        </div>
        <button type="button" class="btn btn-medical" data-bs-toggle="modal" data-bs-target="#modalUser">
            <i class="fas fa-plus me-1"></i>Tambah User
        </button>
    </div>

    <div class="card card-medical">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table align-middle">
                    <thead>
                        <tr>
                            <th>#</th><th>Nama</th><th>Email</th><th>Role</th><th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $i => $u)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td><strong>{{ $u->name }}</strong></td>
                                <td>{{ $u->email }}</td>
                                <td>
                                    @php $badge = [
                                        'admin' => 'background:rgba(31,41,55,0.1);color:#1f2937;border:1px solid rgba(31,41,55,0.2);',
                                        'dokter' => 'background:rgba(59,130,246,0.1);color:#1d4ed8;border:1px solid rgba(59,130,246,0.2);',
                                        'apoteker' => 'background:rgba(16,185,129,0.1);color:#047857;border:1px solid rgba(16,185,129,0.2);',
                                        'pasien' => 'background:rgba(6,182,212,0.1);color:#0e7490;border:1px solid rgba(6,182,212,0.2);',
                                    ][$u->role] ?? 'background:rgba(107,114,128,0.1);color:#4b5563;'; @endphp
                                    <span class="badge" style="{{ $badge }}">{{ ucfirst($u->role) }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <button class="btn-action btn-action-edit btn-edit-user"
                                                data-id="{{ $u->id }}"
                                                data-name="{{ $u->name }}"
                                                data-email="{{ $u->email }}"
                                                data-role="{{ $u->role }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        @if($u->id !== auth()->id())
                                            <button class="btn-action btn-action-delete btn-confirm-delete"
                                                    data-url="{{ route('admin.users.destroy', $u->id) }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada user.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@push('modals')
    <div class="modal fade" id="modalUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formUser" action="{{ route('admin.users.store') }}" method="POST" class="ajax-form">
                    @csrf
                    <input type="hidden" name="_method" id="userMethod" value="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="userTitle"><i class="fas fa-user-plus me-2" style="color:var(--medical-green);"></i>Tambah User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="name" id="uName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" id="uEmail" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Password <small class="text-muted">(kosongkan jika tidak diubah saat edit)</small></label>
                            <input type="password" name="password" id="uPassword" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Role</label>
                            <select name="role" id="uRole" class="form-select" required>
                                <option value="admin">Admin</option>
                                <option value="dokter">Dokter</option>
                                <option value="apoteker">Apoteker</option>
                                <option value="pasien">Pasien</option>
                            </select>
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

@push('scripts')
<script>
    $(document).on('click', '.btn-edit-user', function () {
        const d = $(this).data();
        $('#userTitle').html('<i class="fas fa-edit me-2" style="color:var(--medical-green);"></i>Edit User');
        $('#userMethod').val('PUT');
        $('#formUser').attr('action', '{{ url("admin/users") }}/' + d.id);
        $('#uName').val(d.name);
        $('#uEmail').val(d.email);
        $('#uRole').val(d.role);
        $('#uPassword').val('');
        new bootstrap.Modal(document.getElementById('modalUser')).show();
    });

    $('#modalUser').on('hidden.bs.modal', function () {
        $('#userTitle').html('<i class="fas fa-user-plus me-2" style="color:var(--medical-green);"></i>Tambah User');
        $('#userMethod').val('POST');
        $('#formUser').attr('action', '{{ route("admin.users.store") }}');
        $('#formUser')[0].reset();
    });
</script>
@endpush
