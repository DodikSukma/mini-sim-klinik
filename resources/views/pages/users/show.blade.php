@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
    <h3 class="page-title"><i class="fas fa-user me-2"></i>Detail User</h3>

    <div class="card card-medical">
        <div class="card-body">
            <table class="table table-borderless">
                <tr><th style="width: 160px;">Nama</th><td>{{ $user->name }}</td></tr>
                <tr><th>Email</th><td>{{ $user->email }}</td></tr>
                <tr><th>Role</th><td><span class="badge bg-primary">{{ ucfirst($user->role) }}</span></td></tr>
                <tr><th>Terdaftar</th><td>{{ $user->created_at->format('d F Y H:i') }}</td></tr>
            </table>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>
@endsection
