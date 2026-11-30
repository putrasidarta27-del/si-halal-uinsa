<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $laporan->nomor_laporan ?? 'Laporan Pemeriksaan Halal' }}</title>
    <style>
        @page {
            margin: 22mm 20mm 22mm 20mm;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10.5pt;
            color: #1B3529;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }

        /* Kop Surat Resmi LPH UINSA */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .kop-logo-cell {
            width: 64px;
            vertical-align: middle;
            padding-right: 12px;
        }

        .kop-text-cell {
            vertical-align: middle;
            text-align: left;
        }

        .kop-instansi {
            font-size: 13pt;
            font-weight: bold;
            color: #103F35;
            letter-spacing: 0.4px;
            margin: 0;
        }

        .kop-sub-instansi {
            font-size: 10.5pt;
            font-weight: bold;
            color: #203B2E;
            margin: 2px 0 0 0;
        }

        .kop-alamat {
            font-size: 8.5pt;
            color: #5A6D61;
            margin: 3px 0 0 0;
        }

        .kop-line-thick {
            border-top: 2.5px solid #103F35;
            margin-top: 8px;
        }

        .kop-line-gold {
            border-top: 1.5px solid #D3AF61;
            margin-top: 2px;
            margin-bottom: 16px;
        }

        /* Judul Laporan */
        .doc-header {
            text-align: center;
            margin-bottom: 18px;
        }

        .doc-title {
            font-size: 12.5pt;
            font-weight: bold;
            color: #103F35;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin: 0 0 4px 0;
        }

        .doc-number {
            font-size: 10.5pt;
            font-weight: bold;
            color: #203B2E;
            margin: 0;
        }

        /* Tabel Identitas */
        .section-heading {
            font-size: 10pt;
            font-weight: bold;
            color: #103F35;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 1px solid #D5DFD8;
            padding-bottom: 4px;
            margin: 16px 0 10px 0;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            background-color: #F8FAF9;
            border: 1px solid #DCE5DF;
        }

        .meta-table td {
            padding: 7px 10px;
            vertical-align: top;
            font-size: 9.5pt;
            border-bottom: 1px solid #E7EEE9;
        }

        .meta-table tr:last-child td {
            border-bottom: none;
        }

        .meta-label {
            width: 28%;
            color: #5A6D61;
            font-weight: bold;
        }

        .meta-colon {
            width: 3%;
            color: #5A6D61;
        }

        .meta-value {
            width: 69%;
            color: #1B3529;
        }

        /* Blok Konten */
        .content-box {
            border: 1px solid #DCE5DF;
            background-color: #FFFFFF;
            padding: 10px 12px;
            margin-bottom: 12px;
            font-size: 9.5pt;
            color: #203B2E;
        }

        .ulang-box {
            border: 1px solid #D6E7DC;
            background-color: #F4FBF6;
            padding: 10px 12px;
            margin-bottom: 12px;
            font-size: 9.5pt;
            color: #1B3529;
        }

        .kesimpulan-box {
            border: 1px solid #E6D8B4;
            background-color: #FCF9F0;
            padding: 10px 12px;
            margin-bottom: 16px;
            font-size: 9.5pt;
            color: #1B3529;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 9px;
            font-size: 8.5pt;
            font-weight: bold;
            border-radius: 3px;
            background-color: #E6F4EA;
            color: #103F35;
            border: 1px solid #B7DEC2;
        }

        .status-badge-amber {
            background-color: #FEF3C7;
            color: #92400E;
            border: 1px solid #FDE68A;
        }

        /* Tanda Tangan & Footer */
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 22px;
        }

        .signature-left {
            width: 55%;
            vertical-align: bottom;
            font-size: 8.5pt;
            color: #6A7C70;
        }

        .signature-right {
            width: 45%;
            text-align: center;
            vertical-align: top;
            font-size: 9.5pt;
        }

        .signature-space {
            height: 52px;
        }

        .signature-name {
            font-weight: bold;
            color: #103F35;
            text-decoration: underline;
        }

        .footer-note {
            margin-top: 18px;
            padding-top: 8px;
            border-top: 1px solid #E3EAE5;
            font-size: 8pt;
            color: #7B8B7F;
            text-align: center;
        }
    </style>
</head>
<body>

    @php
        $logoPng = public_path('images/logo-uinsa.png');
        $logoLph = public_path('images/logo-lph.png');
        $logoPath = file_exists($logoLph) ? $logoLph : (file_exists($logoPng) ? $logoPng : null);

        $produkNama = $laporan->nama_produk ?? ($produkList->first()->nama_produk ?? 'Produk Halal');
        $tglPeriksa = \App\Http\Controllers\LaporanController::formatTanggalPanjang($laporan->tanggal_pemeriksaan ?? $laporan->tanggal_laporan);
        $tglLaporan = \App\Http\Controllers\LaporanController::formatTanggalPanjang($laporan->tanggal_laporan);
    @endphp

    <!-- Kop Resmi LPH UINSA -->
    <table class="kop-table">
        <tr>
            @if ($logoPath)
                <td class="kop-logo-cell">
                    <img src="{{ $logoPath }}" alt="Logo LPH UINSA" style="width: 56px; height: auto;">
                </td>
            @endif
            <td class="kop-text-cell">
                <div class="kop-instansi">LEMBAGA PEMERIKSA HALAL (LPH)</div>
                <div class="kop-sub-instansi">UNIVERSITAS ISLAM NEGERI SUNAN AMPEL SURABAYA</div>
                <div class="kop-alamat">Jl. Ahmad Yani No. 117, Jemur Wonosari, Kec. Wonocolo, Surabaya, Jawa Timur 60237</div>
            </td>
        </tr>
    </table>
    <div class="kop-line-thick"></div>
    <div class="kop-line-gold"></div>

    <!-- Judul Dokumen -->
    <div class="doc-header">
        <div class="doc-title">Laporan Hasil Pemeriksaan Halal</div>
        <div class="doc-number">Nomor: {{ $laporan->nomor_laporan }}</div>
    </div>

    <!-- Identitas Usaha, Produk & Pemeriksaan -->
    <div class="section-heading">I. Identitas Pengajuan &amp; Pemeriksaan</div>
    <table class="meta-table">
        <tr>
            <td class="meta-label">Nomor Pengajuan</td>
            <td class="meta-colon">:</td>
            <td class="meta-value"><strong>{{ $laporan->nomor_pengajuan }}</strong></td>
        </tr>
        <tr>
            <td class="meta-label">Nama Pelaku Usaha</td>
            <td class="meta-colon">:</td>
            <td class="meta-value">{{ $laporan->nama_usaha ?? $laporan->nama_pelaku_usaha ?? '-' }}</td>
        </tr>
        @if (!empty($laporan->nama_penanggung_jawab))
        <tr>
            <td class="meta-label">Penanggung Jawab</td>
            <td class="meta-colon">:</td>
            <td class="meta-value">{{ $laporan->nama_penanggung_jawab }}</td>
        </tr>
        @endif
        @if (!empty($laporan->alamat_pelaku_usaha))
        <tr>
            <td class="meta-label">Alamat Usaha</td>
            <td class="meta-colon">:</td>
            <td class="meta-value">{{ $laporan->alamat_pelaku_usaha }}</td>
        </tr>
        @endif
        <tr>
            <td class="meta-label">Produk yang Diperiksa</td>
            <td class="meta-colon">:</td>
            <td class="meta-value">{{ $produkNama }}</td>
        </tr>
        <tr>
            <td class="meta-label">Auditor Pemeriksa</td>
            <td class="meta-colon">:</td>
            <td class="meta-value">{{ $laporan->nama_auditor }}</td>
        </tr>
        <tr>
            <td class="meta-label">Tanggal Pemeriksaan Awal</td>
            <td class="meta-colon">:</td>
            <td class="meta-value">{{ $tglPeriksa }}</td>
        </tr>
        <tr>
            <td class="meta-label">Tanggal Laporan</td>
            <td class="meta-colon">:</td>
            <td class="meta-value">{{ $tglLaporan }}</td>
        </tr>
        <tr>
            <td class="meta-label">Status Akhir</td>
            <td class="meta-colon">:</td>
            <td class="meta-value">
                @if (($laporan->hasil_laporan ?? 'Selesai') === 'Selesai')
                    <span class="status-badge">Selesai • Sesuai</span>
                @else
                    <span class="status-badge status-badge-amber">Perlu Tindak Lanjut</span>
                @endif
            </td>
        </tr>
    </table>

    <!-- Ringkasan Hasil -->
    <div class="section-heading">II. Ringkasan Hasil Pemeriksaan</div>
    <div class="content-box">
        {!! nl2br(e($laporan->ringkasan_hasil)) !!}
    </div>

    <!-- Temuan -->
    <div class="section-heading">III. Temuan Pemeriksaan</div>
    <div class="content-box">
        {!! nl2br(e($laporan->temuan)) !!}
    </div>

    <!-- Hasil Pemeriksaan Ulang -->
    <div class="section-heading">IV. Hasil Pemeriksaan Ulang</div>
    <div class="ulang-box">
        {!! nl2br(e($laporan->hasil_pemeriksaan_ulang)) !!}
    </div>

    <!-- Kesimpulan -->
    <div class="section-heading">V. Kesimpulan</div>
    <div class="kesimpulan-box">
        {!! nl2br(e($laporan->kesimpulan)) !!}
    </div>

    <!-- Tanda Tangan -->
    <table class="signature-table">
        <tr>
            <td class="signature-left">
                <div>Status Dokumen: <strong>{{ $laporan->status_laporan ?? 'Tersimpan' }}</strong></div>
                <div>Disimpan pada: {{ \App\Http\Controllers\LaporanController::formatWaktuLengkap($laporan->waktu_disimpan ?? $laporan->tanggal_laporan) }}</div>
            </td>
            <td class="signature-right">
                <div>Surabaya, {{ $tglLaporan }}</div>
                <div>Auditor Halal LPH UINSA,</div>
                <div class="signature-space"></div>
                <div class="signature-name">{{ $laporan->nama_auditor }}</div>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        Dokumen ini diterbitkan secara resmi oleh Sistem Informasi Pendampingan &amp; Sertifikasi Halal LPH UINSA.
    </div>

</body>
</html>
