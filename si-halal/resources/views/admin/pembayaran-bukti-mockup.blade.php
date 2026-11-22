<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran • {{ $pengajuan->nomor_pengajuan ?? 'Pembayaran' }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        body {
            background-color: #525659;
            color: #203B2E;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 30px 16px;
        }
        .toolbar {
            width: 100%;
            max-width: 680px;
            background: #323639;
            color: #FFFFFF;
            padding: 10px 18px;
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .paper {
            background-color: #FFFFFF;
            width: 100%;
            max-width: 680px;
            min-height: 700px;
            padding: 50px 44px;
            border-radius: 4px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.35);
        }
        .tag-dummy {
            font-size: 11px;
            font-weight: 700;
            color: #997323;
            letter-spacing: 0.06em;
            margin-bottom: 24px;
        }
        .doc-title {
            font-size: 20px;
            font-weight: 700;
            color: #103F35;
            margin-bottom: 6px;
        }
        .doc-code {
            font-size: 15px;
            font-weight: 600;
            color: #203B2E;
            margin-bottom: 30px;
        }
        .receipt-box {
            background: #F9FBFA;
            border: 1px dashed #C5D6CE;
            border-radius: 6px;
            padding: 24px;
            margin-bottom: 30px;
        }
        .meta-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #EDF1EE;
            font-size: 12px;
        }
        .meta-row:last-child {
            border-bottom: none;
        }
        .meta-label {
            color: #7B8B7F;
        }
        .meta-val {
            font-weight: 600;
            color: #203B2E;
        }
        .nominal-highlight {
            font-size: 20px;
            font-weight: 700;
            color: #103F35;
            text-align: center;
            padding: 16px 0 6px 0;
        }
        .footer-note {
            border-top: 1px solid #EDF1EE;
            padding-top: 20px;
            font-size: 11px;
            color: #869287;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div>{{ $pembayaran->nama_file_bukti ?? 'bukti_transfer.pdf' }}</div>
        <div>Halaman 1 / 1</div>
    </div>

    <div class="paper">
        <div class="tag-dummy">BUKTI TRANSFER • DATA SIMULASI</div>
        <div class="doc-title">BUKTI PEMBAYARAN SERTIFIKASI HALAL</div>
        <div class="doc-code">{{ $pengajuan->nomor_pengajuan ?? '-' }} • {{ $pelaku->nama_usaha ?? '-' }}</div>

        <div class="receipt-box">
            <div class="nominal-highlight">
                Rp{{ number_format($pembayaran->nominal_pembayaran ?? $pembayaran->nominal_tagihan, 0, ',', '.') }}
            </div>
            <div style="text-align: center; font-size: 11px; color: #7B8B7F; margin-bottom: 18px;">
                STATUS: {{ strtoupper($pembayaran->status_pembayaran) }}
            </div>

            <div class="meta-row">
                <span class="meta-label">Nomor Pengajuan</span>
                <span class="meta-val">{{ $pengajuan->nomor_pengajuan }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Nama Pengirim</span>
                <span class="meta-val">{{ $pembayaran->nama_pengirim ?? $pelaku->nama_usaha }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Metode Pembayaran</span>
                <span class="meta-val">{{ $pembayaran->metode_pembayaran ?? 'Transfer bank manual' }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Tanggal Pembayaran</span>
                <span class="meta-val">{{ $pembayaran->tanggal_pembayaran ? \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->isoFormat('D MMMM Y, HH.mm') . ' WIB' : '20 November 2026, 09.15 WIB' }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Nominal Tagihan</span>
                <span class="meta-val">Rp{{ number_format($pembayaran->nominal_tagihan, 0, ',', '.') }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Nama Berkas Bukti</span>
                <span class="meta-val">{{ $pembayaran->nama_file_bukti ?? 'bukti_transfer.pdf' }}</span>
            </div>
        </div>

        <div class="footer-note">
            Dokumen simulasi bukti transfer perbankan LPH UIN Sunan Ampel Surabaya.<br>
            Hanya digunakan untuk keperluan verifikasi administrasi internal.
        </div>
    </div>
</body>
</html>
