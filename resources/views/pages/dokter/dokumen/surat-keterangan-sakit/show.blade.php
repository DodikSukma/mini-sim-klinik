{{-- View detail Surat Keterangan Sakit (read-only, untuk modal "Lihat") --}}

<div class="modal-header" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; border-radius: 14px 14px 0 0;">
    <h5 class="modal-title">
        <i class="fas fa-eye me-2"></i>Detail Surat Keterangan Sakit
    </h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body" style="padding: 24px;">
    <table class="table table-sm table-borderless">
        <tr><th style="width:35%">No. Surat</th><td><code>{{ $record->no_surat }}</code></td></tr>
        <tr><th>Pasien</th><td>{{ strtoupper($pasien->nama) }}</td></tr>
        <tr><th>Tanggal Mulai</th><td>{{ $record->tanggal_mulai->format('d/m/Y') }}</td></tr>
        <tr><th>Tanggal Selesai</th><td>{{ $record->tanggal_selesai->format('d/m/Y') }}</td></tr>
        <tr><th>Lama Istirahat</th><td><strong>{{ $record->lama_istirahat }} hari</strong></td></tr>
        <tr><th>Diagnosa</th><td>{{ $record->diagnosa }}</td></tr>
        <tr><th>Keterangan</th><td>{{ $record->keterangan ?? '-' }}</td></tr>
        <tr><th>Dokter</th><td>{{ $record->dokter->name }}</td></tr>
        <tr><th>Dibuat</th><td>{{ $record->created_at->format('d-m-Y H:i') }}</td></tr>
    </table>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
    <a href="{{ route('dokter.pasien.dokumen.print', [$pasien->id, $record->dokumenPasien->id ?? 0]) }}"
       target="_blank" class="btn btn-medical">
        <i class="fas fa-print me-1"></i>Cetak PDF
    </a>
</div>
