<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $dokumen->nama_dokumen ?? 'Pratinjau Dokumen' }} • SI-HALAL LPH UINSA</title>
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
            max-width: 720px;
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
            max-width: 720px;
            min-height: 840px;
            padding: 56px 48px;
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
            font-size: 16px;
            font-weight: 600;
            color: #203B2E;
            margin-bottom: 36px;
        }
        .meta-group {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-bottom: 40px;
        }
        .meta-label {
            font-size: 11px;
            color: #7B8B7F;
        }
        .meta-val {
            font-size: 14px;
            font-weight: 600;
            color: #203B2E;
            margin-top: 3px;
        }
        .footer-note {
            border-top: 1px solid #EDF1EE;
            padding-top: 24px;
            font-size: 11px;
            color: #869287;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div>{{ $dokumen->nama_file ?? 'dokumen.pdf' }}</div>
        <div>Halaman 1 / 1</div>
    </div>

    <div class="paper">
        <div class="tag-dummy">CONTOH DOKUMEN • DATA DUMMY</div>
        <div class="doc-title">{{ strtoupper($dokumen->nama_dokumen ?? 'DOKUMEN PERSYARATAN') }}</div>
        <div class="doc-code">{{ $dokumen->nama_file ?? 'REG-DOKUMEN' }}</div>

        <div class="meta-group">
            <div>
                <div class="meta-label">Nama Dokumen</div>
                <div class="meta-val">{{ $dokumen->nama_dokumen }}</div>
            </div>
            <div>
                <div class="meta-label">Ukuran Berkas</div>
                <div class="meta-val">{{ $dokumen->ukuran_file ? $dokumen->ukuran_file . ' KB' : '1,2 MB' }}</div>
            </div>
            <div>
                <div class="meta-label">Tanggal Unggah</div>
                <div class="meta-val">{{ $dokumen->tanggal_unggah ? \Carbon\Carbon::parse($dokumen->tanggal_unggah)->isoFormat('D MMMM Y') : '20 November 2026' }}</div>
            </div>
            <div>
                <div class="meta-label">Status Dokumen</div>
                <div class="meta-val">{{ $dokumen->status_dokumen }}</div>
            </div>
        </div>

        <div class="footer-note">
            Dokumen simulasi sistem LPH UIN Sunan Ampel Surabaya.<br>
            Ilustrasi berkas untuk pratinjau persyaratan sertifikasi halal.
        </div>
    </div>
</body>
</html>
