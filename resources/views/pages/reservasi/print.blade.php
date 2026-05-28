<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Reservasi - {{ $reservasi->no_antrian }}</title>
    <style>
        /* PDF-specific CSS — keep simple, dompdf has limited CSS support */
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
            margin: 0;
            padding: 0;
        }
        .page { padding: 18px; }

        .header {
            text-align: center;
            border-bottom: 2px solid #047857;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }
        .header h2 {
            margin: 0;
            color: #047857;
            font-size: 16px;
            letter-spacing: 1px;
        }
        .header p {
            margin: 2px 0 0;
            font-size: 9px;
            color: #555;
        }

        h3.title {
            text-align: center;
            font-size: 13px;
            margin: 8px 0 12px;
            color: #047857;
        }

        .antrian-box {
            border: 2px dashed #10b981;
            background: #f0fdf4;
            border-radius: 8px;
            text-align: center;
            padding: 16px;
            margin: 8px auto 14px;
        }
        .antrian-box .label {
            font-size: 10px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .antrian-box .no {
            font-size: 38px;
            font-weight: bold;
            color: #047857;
            line-height: 1;
            margin-top: 4px;
        }

        table.detail {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        table.detail td {
            padding: 5px 4px;
            vertical-align: top;
            border-bottom: 1px dotted #ddd;
            font-size: 11px;
        }
        table.detail td.label {
            width: 38%;
            color: #555;
        }
        table.detail td.value {
            font-weight: bold;
        }

        .notice {
            margin-top: 14px;
            padding: 8px;
            border: 1px solid #ddd;
            background: #fff8e1;
            border-radius: 4px;
            font-size: 10px;
            color: #4b5563;
        }

        .footer {
            text-align: center;
            font-size: 9px;
            color: #777;
            margin-top: 16px;
            border-top: 1px solid #ddd;
            padding-top: 6px;
        }
    </style>
</head>
<body>
    <div class="page">

        <div class="header">
            <h2>KLINIK SIM</h2>
            <p>Jl. Contoh No. 123, Jakarta &nbsp;|&nbsp; Telp: 021-1234567</p>
        </div>

        <h3 class="title">BUKTI RESERVASI PASIEN</h3>

        <div class="antrian-box">
            <div class="label">Nomor Antrian</div>
            <div class="no">{{ $reservasi->no_antrian }}</div>
        </div>

        <table class="detail">
            <tr>
                <td class="label">Nama Pasien</td>
                <td class="value">: {{ strtoupper($reservasi->pasien->nama) }}</td>
            </tr>
            <tr>
                <td class="label">No Telp</td>
                <td class="value">: {{ $reservasi->pasien->no_telp ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Dokter</td>
                <td class="value">: dr. {{ $reservasi->jadwal->dokter->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Poli</td>
                <td class="value">: {{ $reservasi->section->nama ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Reservasi</td>
                <td class="value">: {{ $reservasi->tanggal_reservasi->translatedFormat('l, d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">Jam Praktik</td>
                <td class="value">: {{ \Illuminate\Support\Str::substr($reservasi->jadwal->jam_mulai, 0, 5) }} - {{ \Illuminate\Support\Str::substr($reservasi->jadwal->jam_selesai, 0, 5) }}</td>
            </tr>
            <tr>
                <td class="label">Jenis Layanan</td>
                <td class="value">: {{ strtoupper($reservasi->layanan) }}</td>
            </tr>
            @if($reservasi->layanan === 'bpjs' && $reservasi->no_bpjs)
            <tr>
                <td class="label">No. BPJS</td>
                <td class="value">: <strong>{{ $reservasi->no_bpjs }}</strong></td>
            </tr>
            @endif
            <tr>
                <td class="label">Status</td>
                <td class="value">: {{ strtoupper($reservasi->status_label) }}</td>
            </tr>
            @if($reservasi->catatan)
            <tr>
                <td class="label">Catatan</td>
                <td class="value">: {{ $reservasi->catatan }}</td>
            </tr>
            @endif
        </table>

        <div class="notice">
            <strong>PERHATIAN:</strong><br>
            1. Harap datang 15 menit sebelum jadwal untuk proses pendaftaran ulang.<br>
            2. Tunjukkan bukti reservasi ini di bagian pendaftaran.<br>
            3. Pembatalan dapat dilakukan sampai 1 jam sebelum jadwal praktik.
        </div>

        <div class="footer">
            Dicetak: {{ now()->translatedFormat('d F Y H:i') }} &nbsp;|&nbsp; Bukti reservasi resmi Klinik SIM
        </div>

    </div>
</body>
</html>
