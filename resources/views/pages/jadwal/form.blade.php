@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
            <i class="fas fa-calendar-plus"></i>
        </div>
        <h3 class="page-title">Tambah Jadwal Praktik</h3>
    </div>

    <div class="card card-medical">
        <div class="card-body">
            <form action="{{ route('dokter.jadwal.store') }}" method="POST" class="ajax-form">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Hari</label>
                        <select name="hari" class="form-select" required>
                            @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $h)
                                <option value="{{ $h }}">{{ $h }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Kuota</label>
                        <input type="number" name="kuota" min="1" max="100" value="10" class="form-control" required>
                    </div>
                </div>
                <div class="mt-4 text-end">
                    <a href="{{ route('dokter.jadwal.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-medical">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
