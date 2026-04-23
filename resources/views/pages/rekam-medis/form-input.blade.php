@extends('layouts.app')

@section('title', 'Form Input Rekam Medis')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--medical-green),var(--medical-dark-green));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
            <i class="fas fa-notes-medical"></i>
        </div>
        <h3 class="page-title">Form Input Rekam Medis</h3>
    </div>

    <div class="card card-medical">
        <div class="card-header">
            <i class="fas fa-file-medical me-2"></i>Pemeriksaan Pasien
        </div>
        <div class="card-body">
            <form action="{{ route('dokter.rekam-medis.store') }}" method="POST" class="ajax-form">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Pasien <span class="text-danger">*</span></label>
                        <select name="pasien_id" class="form-select" required>
                            <option value="">-- Pilih Pasien --</option>
                            @foreach($pasiens as $p)
                                <option value="{{ $p->id }}">{{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Keluhan <span class="text-danger">*</span></label>
                        <textarea name="keluhan" rows="3" class="form-control" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Diagnosa <span class="text-danger">*</span></label>
                        <textarea name="diagnosa" rows="3" class="form-control" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tindakan <span class="text-danger">*</span></label>
                        <textarea name="tindakan" rows="3" class="form-control" required></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Resep</label>
                        <textarea name="resep" rows="3" class="form-control"></textarea>
                    </div>
                </div>
                <div class="mt-4 text-end">
                    <a href="{{ route('dokter.rekam-medis.index') }}" class="btn btn-light border">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                    <button type="submit" class="btn btn-medical">
                        <i class="fas fa-save me-1"></i>Simpan EMR
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
