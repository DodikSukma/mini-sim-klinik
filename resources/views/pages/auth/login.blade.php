@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="row justify-content-center align-items-center" style="min-height: 70vh;">
        <div class="col-md-5 col-lg-4">
            <div class="text-center mb-4">
                <div class="d-inline-flex justify-content-center align-items-center rounded-3 shadow-sm mb-3" style="width: 76px; height: 76px; background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green)); box-shadow: 0 8px 24px rgba(16,185,129,0.3);">
                    <i class="fas fa-clinic-medical fa-2x text-white"></i>
                </div>
                <h3 class="fw-bold" style="color: var(--medical-dark-green);">Selamat Datang Kembali</h3>
                <p class="text-muted">Silakan masuk ke akun SIM Klinik Anda</p>
            </div>

            <div class="card card-medical">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
                        @csrf

                        <div class="mb-4">
                            <label class="form-label">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0" style="color: var(--medical-green);">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" name="email" value="{{ old('email') }}"
                                       class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror"
                                       placeholder="contoh@email.com" required autofocus>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0" style="color: var(--medical-green);">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" name="password"
                                       class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror" 
                                       placeholder="Masukkan kata sandi" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember" style="border-color: var(--medical-green);">
                                <label class="form-check-label text-muted" for="remember">Ingat saya</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-medical w-100 py-2 fs-5">
                            <i class="fas fa-sign-in-alt me-2"></i>Masuk Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3" style="border-top: 1px solid rgba(16,185,129,0.1);">
                        <p class="text-muted mb-1">Belum memiliki akun klinik?</p>
                        <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color: var(--medical-dark-green);">
                            Daftar Sebagai Pasien Baru <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
