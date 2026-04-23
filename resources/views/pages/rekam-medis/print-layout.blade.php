<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekam Medis - {{ $emr->pasien->nama ?? 'Pasien' }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; margin: 0; padding: 20px; }
        .header { border-bottom: 3px double #27ae60; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; color: #27ae60; font-size: 22px; letter-spacing: 1px; }
        .header .subtitle { font-size: 11px; color: #666; margin-top: 2px; }
        .doc-title { text-align: center; font-size: 16px; font-weight: bold; text-decoration: underline; margin: 14px 0 18px; letter-spacing: 2px; }
        .info-table { width: 100%; margin-bottom: 18px; border-collapse: collapse; }
        .info-table td { padding: 4px 6px; vertical-align: top; }
        .info-table td:first-child { width: 130px; font-weight: bold; color: #555; }
        .section { margin-bottom: 14px; }
        .section-title { background: #2ecc71; color: white; padding: 6px 10px; font-weight: bold; font-size: 12px; margin-bottom: 6px; border-radius: 3px; }
        .section-content { padding: 8px 10px; border: 1px solid #ddd; background: #f8fcf8; min-height: 40px; white-space: pre-line; }
        table.resep-table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.resep-table th, table.resep-table td { border: 1px solid #bbb; padding: 5px 8px; text-align: left; }
        table.resep-table th { background: #27ae60; color: white; }
        .footer { margin-top: 40px; width: 100%; }
        .signature { width: 260px; float: right; text-align: center; }
        .signature .space { height: 60px; }
        .signature .line { border-top: 1px solid #000; padding-top: 4px; }
        .muted { font-size: 10px; color: #888; text-align: center; margin-top: 30px; border-top: 1px dashed #bbb; padding-top: 6px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>KLINIK SEHAT SENTOSA</h1>
        <div class="subtitle">
            Jl. Kesehatan No. 123, Kota Sehat &middot; Telp: (021) 555-1234 &middot; Email: info@kliniksehat.id
        </div>
    </div>

    <div class="doc-title">REKAM MEDIS PASIEN</div>

    <table class="info-table">
        <tr>
            <td>No. Rekam Medis</td>
            <td>: <strong>RM-{{ str_pad($emr->pasien_id, 6, '0', STR_PAD_LEFT) }}</strong></td>
            <td>Tanggal Pemeriksaan</td>
            <td>: {{ $emr->tanggal->format('d F Y') }}</td>
        </tr>
        <tr>
            <td>Nama Pasien</td>
            <td>: <strong>{{ $emr->pasien->nama ?? '-' }}</strong></td>
            <td>Jenis Kelamin</td>
            <td>: {{ $emr->pasien->jenis_kelamin ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Lahir</td>
            <td>: {{ optional($emr->pasien->tanggal_lahir)->format('d M Y') ?? '-' }}</td>
            <td>Alamat</td>
            <td>: {{ $emr->pasien->alamat ?? '-' }}</td>
        </tr>
        <tr>
            <td>Dokter Pemeriksa</td>
            <td>: <strong>dr. {{ $emr->dokter->name ?? '-' }}</strong></td>
            <td>No. Telp</td>
            <td>: {{ $emr->pasien->no_telp ?? '-' }}</td>
        </tr>
    </table>

    <div class="section">
        <div class="section-title">1. KELUHAN (ANAMNESIS)</div>
        <div class="section-content">{{ $emr->keluhan }}</div>
    </div>

    <div class="section">
        <div class="section-title">2. DIAGNOSA</div>
        <div class="section-content">{{ $emr->diagnosa }}</div>
    </div>

    <div class="section">
        <div class="section-title">3. TINDAKAN</div>
        <div class="section-content">{{ $emr->tindakan }}</div>
    </div>

    <div class="section">
        <div class="section-title">4. RESEP OBAT</div>
        <div class="section-content">{{ $emr->resep ?? '-' }}</div>

        @if($emr->resepItems && $emr->resepItems->count() > 0)
            <table class="resep-table">
                <thead>
                    <tr>
                        <th style="width: 30px;">No</th>
                        <th>Nama Obat</th>
                        <th style="width: 80px;">Jumlah</th>
                        <th>Aturan Pakai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($emr->resepItems as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $item->obat->nama_obat ?? '-' }}</td>
                            <td>{{ $item->jumlah }} {{ $item->obat->satuan ?? '' }}</td>
                            <td>{{ $item->aturan }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="footer">
        <div class="signature">
            <div>{{ $emr->tanggal->format('d F Y') }}</div>
            <div>Dokter Pemeriksa,</div>
            <div class="space"></div>
            <div class="line"><strong>dr. {{ $emr->dokter->name ?? '-' }}</strong></div>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div class="muted">
        Dokumen ini dicetak secara elektronik dari SIM Klinik pada
        {{ now()->format('d F Y H:i') }} WIB &middot; Bersifat rahasia medis.
    </div>

</body>
</html>
