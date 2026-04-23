@extends('layouts.app')

@section('title', 'Daftar Pasien')

@section('content')
    <div class="row justify-content-center pt-2 pb-5">
        <div class="col-md-9 col-lg-8">
            <div class="text-center mb-4">
                <div class="d-inline-flex justify-content-center align-items-center rounded-3 shadow-sm mb-3" style="width: 76px; height: 76px; background: linear-gradient(135deg, var(--medical-green), var(--medical-dark-green)); box-shadow: 0 8px 24px rgba(16,185,129,0.3);">
                    <i class="fas fa-user-plus fa-2x text-white"></i>
                </div>
                <h3 class="fw-bold" style="color: var(--medical-dark-green);">Pendaftaran Pasien</h3>
                <p class="text-muted">Isi formulir di bawah ini dengan data yang benar</p>
            </div>

            <div class="card card-medical">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('register') }}" class="needs-validation" novalidate>
                        @csrf

                        <div class="d-flex align-items-center gap-2 mb-4">
                            <div class="rounded-2 d-flex align-items-center justify-content-center" style="width:32px;height:32px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));color:#fff;font-size:0.8rem;flex-shrink:0;">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <h5 class="fw-bold mb-0" style="color:var(--medical-dark-green);">Data Pribadi</h5>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-12">
                                <label class="form-label">Nama Lengkap Sesuai KTP <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white" style="color:var(--medical-green);"><i class="fas fa-user"></i></span>
                                    <input type="text" name="name" value="{{ old('name') }}"
                                           class="form-control @error('name') is-invalid @enderror" placeholder="Cth: Budi Santoso" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white" style="color:var(--medical-green);"><i class="fas fa-venus-mars"></i></span>
                                    <select name="jenis_kelamin" class="form-select" required>
                                        <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                        <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white" style="color:var(--medical-green);"><i class="fas fa-calendar-alt"></i></span>
                                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">No. Telepon / WhatsApp <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white" style="color:var(--medical-green);"><i class="fas fa-phone"></i></span>
                                    <input type="text" name="no_telp" value="{{ old('no_telp') }}" class="form-control" placeholder="Cth: 08123456789" required>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea name="alamat" rows="2" class="form-control" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan" required>{{ old('alamat') }}</textarea>
                            </div>
                        </div>

                        <hr style="border-color: rgba(16,185,129,0.15); margin: 32px 0;">

                        <div class="d-flex align-items-center gap-2 mb-4">
                            <div class="rounded-2 d-flex align-items-center justify-content-center" style="width:32px;height:32px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));color:#fff;font-size:0.8rem;flex-shrink:0;">
                                <i class="fas fa-user-lock"></i>
                            </div>
                            <h5 class="fw-bold mb-0" style="color:var(--medical-dark-green);">Informasi Akun</h5>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label">Email Aktif <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white" style="color:var(--medical-green);"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" value="{{ old('email') }}"
                                           class="form-control @error('email') is-invalid @enderror" placeholder="Cth: email@anda.com" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Kata Sandi <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white" style="color:var(--medical-green);"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password"
                                           class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 karakter" required>
                                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white" style="color:var(--medical-green);"><i class="fas fa-check-circle"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-5 pt-3">
                            <a href="{{ route('login') }}" class="btn btn-light border fw-bold text-muted px-4 py-2" style="border-radius:var(--radius-sm);">
                                <i class="fas fa-arrow-left me-2"></i>Kembali Ke Login
                            </a>
                            <button type="submit" class="btn btn-medical px-5 py-2 fs-5">
                                <i class="fas fa-paper-plane me-2"></i>Daftar Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
