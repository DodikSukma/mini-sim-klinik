@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
    <h3 class="page-title"><i class="fas fa-user-plus me-2"></i>Tambah User</h3>

    <div class="card card-medical">
        <div class="card-body">
            <form action="{{ route('admin.users.store') }}" method="POST" class="ajax-form">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="admin">Admin</option>
                            <option value="dokter">Dokter</option>
                            <option value="apoteker">Apoteker</option>
                            <option value="pasien">Pasien</option>
                        </select>
                    </div>
                </div>
                <div class="text-end mt-4">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-medical">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
