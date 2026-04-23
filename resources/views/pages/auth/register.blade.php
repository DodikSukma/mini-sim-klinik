@extends('layouts.app')

@section('title', 'Daftar Pasien')

@section('content')
    <div class="row justify-content-center pt-2 pb-5">
        <div class="col-md-9">
            <div class="text-center mb-4">
                <div class="d-inline-flex justify-content-center align-items-center bg-white rounded-circle shadow-sm border border-success border-opacity-25 mb-3" style="width: 80px; height: 80px;">
                    <i class="fas fa-user-plus text-success fa-2x"></i>
                </div>
                <h3 class="fw-bold" style="color: var(--medical-dark-green);">Pendaftaran Pasien</h3>
                <p class="text-muted">Isi formulir di bawah ini dengan data yang benar</p>
            </div>

            <div class="card card-medical">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('register') }}" class="needs-validation" novalidate>
                        @csrf

                        <h5 class="text-success fw-bold mb-4 border-bottom pb-2"><i class="fas fa-id-card me-2"></i>Data Pribadi</h5>

                        <div class="row g-4 mb-4">
                            <div class="col-md-12">
                                <label class="form-label">Nama Lengkap Sesuai KTP <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white text-success"><i class="fas fa-user"></i></span>
                                    <input type="text" name="name" value="{{ old('name') }}"
                                           class="form-control @error('name') is-invalid @enderror" placeholder="Cth: Budi Santoso" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white text-success"><i class="fas fa-venus-mars"></i></span>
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
                                    <span class="input-group-text bg-white text-success"><i class="fas fa-calendar-alt"></i></span>
                                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">No. Telepon / WhatsApp <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white text-success"><i class="fas fa-phone"></i></span>
                                    <input type="text" name="no_telp" value="{{ old('no_telp') }}" class="form-control" placeholder="Cth: 08123456789" required>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea name="alamat" rows="2" class="form-control" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan" required>{{ old('alamat') }}</textarea>
                            </div>
                        </div>

                        <h5 class="text-success fw-bold mb-4 mt-5 border-bottom pb-2"><i class="fas fa-user-lock me-2"></i>Informasi Akun</h5>

                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label">Email Aktif <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white text-success"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" value="{{ old('email') }}"
                                           class="form-control @error('email') is-invalid @enderror" placeholder="Cth: email@anda.com" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Kata Sandi <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white text-success"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password"
                                           class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 karakter" required>
                                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white text-success"><i class="fas fa-check-circle"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-5 pt-3">
                            <a href="{{ route('login') }}" class="btn btn-light border fw-bold text-muted px-4 py-2">
                                <i class="fas fa-arrow-left me-2"></i>Kembali Ke Login
                            </a>
                            <button type="submit" class="btn btn-medical px-5 pt-2 pb-2 fs-5">
                                <i class="fas fa-paper-plane me-2"></i>Daftar Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
