-- Data contoh tambahan untuk tabel laporan (konsisten dengan database_sistem_halal_v2.sql)
-- Catatan: Tabel laporan pada SQL v2 sudah memiliki id_laporan 1 (id_pengajuan 1, id_auditor 4)
-- dan id_laporan 2 (id_pengajuan 6, id_auditor 5).
-- File ini menambahkan 3 laporan contoh untuk id_pengajuan 2, 4, dan 8 sesuai penugasan & pemeriksaan yang ada.

INSERT INTO laporan (
    id_laporan,
    nomor_laporan,
    id_pengajuan,
    id_auditor,
    tanggal_pemeriksaan,
    tanggal_laporan,
    ringkasan_hasil,
    temuan,
    kesimpulan,
    hasil_pemeriksaan_ulang,
    hasil_laporan,
    status_laporan,
    waktu_disimpan
) VALUES
(
    3,
    'LHP-2026-0003',
    2,
    5,
    '2026-11-09',
    '2026-11-10',
    'Pemeriksaan mencakup dokumen persyaratan, komposisi bahan baku, serta alur produksi kerupuk udang pada UD Barokah Jaya.',
    '01. Bahan dan komposisi: Merek perisa udang berbeda dari daftar bahan pada dokumen pengajuan. (Status: Menunggu Perbaikan)',
    'Terdapat catatan perbaikan pada daftar bahan perisa udang yang harus dilengkapi pelaku usaha sebelum pengajuan dapat diselesaikan.',
    'Belum dilakukan pemeriksaan ulang karena pelaku usaha masih dalam masa pengiriman dokumen revisi daftar bahan dan sertifikat halal perisa udang.',
    'Perlu Tindak Lanjut',
    'Draf',
    NULL
),
(
    4,
    'LHP-2026-0004',
    4,
    4,
    '2026-11-18',
    '2026-11-19',
    'Pemeriksaan mencakup validasi dokumen NIB, daftar produk, bahan baku madu murni, proses pengemasan, serta penerapan SJPH pada CV Madu Murni Sejahtera.',
    'Tidak ditemukan ketidaksesuaian pada dokumen persyaratan, bahan baku, maupun proses produksi madu murni.',
    'Hasil pemeriksaan memenuhi seluruh kriteria yang ditinjau. Pengajuan dapat dilanjutkan ke tahap berikutnya.',
    'Tidak dilakukan pemeriksaan ulang. Seluruh aspek yang diperiksa telah sesuai pada pemeriksaan awal.',
    'Selesai',
    'Tersimpan',
    '2026-11-19 10:30:00'
),
(
    5,
    'LHP-2026-0005',
    8,
    3,
    '2026-11-17',
    '2026-11-19',
    'Pemeriksaan mencakup verifikasi dokumen, bahan perisa keripik pisang, catatan sanitasi peralatan produksi, dan implementasi SJPH pada CV Berkah Pangan Nusantara.',
    '01. Bahan dan komposisi: Merek perisa pisang yang digunakan berbeda dari daftar bahan pada dokumen pengajuan. (Status: Revisi Diterima)\n02. Proses produksi: Catatan pembersihan alat penggorengan belum tersedia untuk produksi bulan November. (Status: Dalam Perbaikan)',
    'Daftar bahan dan sertifikat halal perisa pisang telah diterima untuk pemeriksaan ulang, namun catatan sanitasi alat masih perlu dilengkapi sebelum laporan difinalisasi.',
    'Dokumen revisi daftar bahan dan sertifikat halal perisa diterima LPH pada 19 Nov 2026 dan menunggu hasil pemeriksaan ulang untuk seluruh catatan perbaikan.',
    'Perlu Tindak Lanjut',
    'Tersimpan',
    '2026-11-19 15:00:00'
);
