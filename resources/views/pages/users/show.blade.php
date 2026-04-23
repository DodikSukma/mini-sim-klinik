@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
            <i class="fas fa-user"></i>
        </div>
        <h3 class="page-title">Detail User</h3>
    </div>

    <div class="card card-medical">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold text-muted" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.04em;">Nama</label>
                    <div class="p-3 rounded-3" style="background:rgba(16,185,129,0.04);border:1px solid rgba(16,185,129,0.1);">{{ $user->name }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold text-muted" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.04em;">Email</label>
                    <div class="p-3 rounded-3" style="background:rgba(16,185,129,0.04);border:1px solid rgba(16,185,129,0.1);">{{ $user->email }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold text-muted" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.04em;">Role</label>
                    <div class="p-3 rounded-3" style="background:rgba(16,185,129,0.04);border:1px solid rgba(16,185,129,0.1);">
                        <span class="badge" style="background:rgba(59,130,246,0.1);color:#1d4ed8;border:1px solid rgba(59,130,246,0.2);">{{ ucfirst($user->role) }}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold text-muted" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.04em;">Terdaftar</label>
                    <div class="p-3 rounded-3" style="background:rgba(16,185,129,0.04);border:1px solid rgba(16,185,129,0.1);">{{ $user->created_at->format('d F Y H:i') }}</div>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.users.index') }}" class="btn btn-light border">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>
@endsection
