<!DOCTYPE html>
<html lang="id">
{{-- Template PDF Surat Keterangan Sakit (via dompdf) --}}
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Sakit - {{ $sks->no_surat }}</title>
    <style>
        @page { margin: 25mm 20mm; }
        body {
            font-family: 'Times New Roman', serif;
            font-size: 12pt;
            color: #000;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h2 { margin: 0; letter-spacing: 1px; }
        .header p { margin: 4px 0; font-size: 10pt; }
        .title {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
            margin: 20px 0 8px 0;
        }
        .no-surat {
            text-align: center;
            font-size: 11pt;
            margin-bottom: 20px;
        }
        .content { margin-bottom: 30px; text-align: justify; }
        .content table { width: 100%; margin: 12px 0; }
        .content table td { padding: 4px 0; vertical-align: top; }
        .content table td.label { width: 35%; }
        .content table td.sep { width: 3%; }
        .ttd {
            margin-top: 40px;
            width: 100%;
        }
        .ttd td { vertical-align: top; padding: 4px 0; }
        .ttd .right {
            text-align: center;
            width: 40%;
            float: right;
        }
        .ttd .right .spacer { height: 70px; }
        .footer-note {
            font-size: 9pt;
            color: #555;
            border-top: 1px solid #ccc;
            padding-top: 6px;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>
    {{-- Kop klinik --}}
    <div class="header">
        <h2>KLINIK SEHAT SENTOSA</h2>
        <p>Jl. Kesehatan No. 123, Denpasar, Bali · Telp: (0361) 123-4567</p>
        <p>Email: info@kliniksehat.id</p>
    </div>

    <div class="title">SURAT KETERANGAN SAKIT</div>
    <div class="no-surat">No: {{ $sks->no_surat }}</div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini, dokter pada Klinik Sehat Sentosa, menerangkan bahwa:</p>

        <table>
            <tr>
                <td class="label">Nama</td><td class="sep">:</td>
                <td><strong>{{ strtoupper($pasien->nama) }}</strong></td>
            </tr>
            <tr>
                <td class="label">Jenis Kelamin</td><td class="sep">:</td>
                <td>{{ $pasien->jenis_kelamin }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Lahir</td><td class="sep">:</td>
                <td>
                    {{ $pasien->tanggal_lahir ? \Carbon\Carbon::parse($pasien->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                </td>
            </tr>
            <tr>
                <td class="label">Umur</td><td class="sep">:</td>
                <td>
                    {{ $pasien->tanggal_lahir ? \Carbon\Carbon::parse($pasien->tanggal_lahir)->age . ' tahun' : '-' }}
                </td>
            </tr>
            <tr>
                <td class="label">Alamat</td><td class="sep">:</td>
                <td>{{ $pasien->alamat ?? '-' }}</td>
            </tr>
        </table>

        <p>
            Berdasarkan hasil pemeriksaan pada tanggal
            <strong>{{ $sks->created_at->translatedFormat('d F Y') }}</strong>,
            pasien tersebut <strong>benar menderita sakit</strong> dengan diagnosa:
        </p>

        <p style="padding-left: 20px; font-style: italic; border-left: 3px solid #000; padding: 8px 14px; background: #f5f5f5;">
            {{ $sks->diagnosa }}
        </p>

        <p>
            Oleh karena itu, yang bersangkutan memerlukan <strong>istirahat</strong> selama
            <strong>{{ $sks->lama_istirahat }} ({{ terbilang($sks->lama_istirahat) }}) hari</strong>,
            terhitung mulai tanggal
            <strong>{{ $sks->tanggal_mulai->translatedFormat('d F Y') }}</strong>
            sampai dengan
            <strong>{{ $sks->tanggal_selesai->translatedFormat('d F Y') }}</strong>.
        </p>

        @if($sks->keterangan)
            <p><strong>Keterangan:</strong> {{ $sks->keterangan }}</p>
        @endif

        <p>Demikian surat keterangan ini dibuat dengan sebenarnya, untuk dipergunakan sebagaimana mestinya.</p>
    </div>

    {{-- Tanda tangan --}}
    <table class="ttd">
        <tr>
            <td>&nbsp;</td>
            <td style="text-align: center; width: 45%;">
                Denpasar, {{ $sks->created_at->translatedFormat('d F Y') }}<br>
                Dokter Pemeriksa,<br>
                <div style="height: 70px;"></div>
                <strong><u>{{ $sks->dokter->name }}</u></strong><br>
                <small>SIP: ---</small>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        Dokumen ini sah tanpa tanda tangan basah karena diproduksi melalui sistem elektronik SIM Klinik.
    </div>
</body>
</html>

@php
    // Helper terbilang sederhana (1-31) — untuk masa istirahat
    if (!function_exists('terbilang')) {
        function terbilang($n) {
            $huruf = ['','satu','dua','tiga','empat','lima','enam','tujuh','delapan','sembilan','sepuluh',
                      'sebelas','dua belas','tiga belas','empat belas','lima belas','enam belas','tujuh belas','delapan belas','sembilan belas','dua puluh',
                      'dua puluh satu','dua puluh dua','dua puluh tiga','dua puluh empat','dua puluh lima','dua puluh enam','dua puluh tujuh','dua puluh delapan','dua puluh sembilan','tiga puluh','tiga puluh satu'];
            return $huruf[$n] ?? (string) $n;
        }
    }
@endphp
