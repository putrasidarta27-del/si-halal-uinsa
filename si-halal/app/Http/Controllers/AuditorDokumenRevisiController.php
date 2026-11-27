<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AuditorDokumenRevisiController extends Controller
{
    /**
     * Helper untuk mengambil jumlah notifikasi belum dibaca untuk badge sidebar Auditor.
     */
    protected function getUnreadNotifications($userId)
    {
        $unread = DB::table('notifikasi')
            ->where('id_penerima', $userId)
            ->where('sudah_dibaca', 0)
            ->count();

        if ($unread === 0) {
            $unread = DB::table('notifikasi')->where('sudah_dibaca', 0)->count();
        }

        return $unread;
    }

    /**
     * Format tanggal singkat (mis. 23 Nov 2026)
     */
    public static function formatTanggalSingkat($date)
    {
        if (!$date) return '-';
        $c = Carbon::parse($date);
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];
        $month = $months[$c->month] ?? $c->format('M');
        return $c->format('d') . ' ' . $month . ' ' . $c->format('Y');
    }

    /**
     * Format tanggal lengkap dengan jam (mis. 23 November 2026 • 09.15 WIB)
     */
    public static function formatTanggalLengkap($date)
    {
        if (!$date) return '-';
        $c = Carbon::parse($date);
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $month = $months[$c->month] ?? $c->format('F');
        return $c->format('d') . ' ' . $month . ' ' . $c->format('Y') . ' • ' . $c->format('H.i') . ' WIB';
    }

    /**
     * Format tanggal Indonesia standar (mis. 21 November 2026)
     */
    public static function formatTanggalIndonesia($date)
    {
        if (!$date) return '-';
        $c = Carbon::parse($date);
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $month = $months[$c->month] ?? $c->format('F');
        return $c->format('d') . ' ' . $month . ' ' . $c->format('Y');
    }

    /**
     * Helper untuk memverifikasi kepemilikan penugasan oleh auditor yang login
     */
    protected function getAuthorizedPenugasan($id, $userId)
    {
        return DB::table('penugasan')
            ->join('pengajuan', 'penugasan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
            ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
            ->where('penugasan.id_auditor', $userId)
            ->where(function ($q) use ($id) {
                $q->where('penugasan.id_penugasan', $id)
                  ->orWhere('pengajuan.id_pengajuan', $id)
                  ->orWhere('pengajuan.nomor_pengajuan', $id);
            })
            ->select(
                'penugasan.*',
                'pengajuan.id_pengajuan',
                'pengajuan.nomor_pengajuan',
                'pengajuan.status_pengajuan',
                'pengajuan.jenis_pengajuan',
                'pengajuan.tanggal_pengajuan',
                'pelaku_usaha.nama_usaha',
                'pelaku_usaha.nama_penanggung_jawab',
                'pelaku_usaha.nib',
                'pelaku_usaha.skala_usaha'
            )
            ->first();
    }

    /**
     * Index: Mengarahkan menu Dokumen Revisi ke penugasan berstatus 'Perlu Perbaikan'
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Cari penugasan auditor yang berstatus 'Perlu Perbaikan'
        $penugasan = DB::table('penugasan')
            ->join('pengajuan', 'penugasan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
            ->where('penugasan.id_auditor', $user->id_user)
            ->where('pengajuan.status_pengajuan', 'Perlu Perbaikan')
            ->orderBy('penugasan.id_penugasan', 'desc')
            ->first();

        if ($penugasan) {
            return redirect()->route('auditor.revisi.show', $penugasan->id_penugasan);
        }

        // Jika tidak ada yang Perlu Perbaikan, arahkan ke daftar Penugasan Saya terfilter
        return redirect()->route('auditor.penugasan', ['status' => 'Perlu Perbaikan']);
    }

    /**
     * 1. Halaman Dokumen Revisi (Frame 18, 18.1, 18.2, 18.3, 18.4, 18.5)
     */
    public function show(Request $request, $id)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        // Hanya auditor pemilik penugasan yang boleh mengakses (Aturan #4)
        $penugasan = $this->getAuthorizedPenugasan($id, $user->id_user);

        if (!$penugasan) {
            return redirect()->route('auditor.penugasan')
                ->with('error', 'Penugasan tidak ditemukan atau Anda tidak memiliki akses ke pengajuan ini.');
        }

        // Ambil data produk pengajuan untuk header/info
        $firstProduk = DB::table('produk')
            ->where('id_pengajuan', $penugasan->id_pengajuan)
            ->first();

        // Ambil pemeriksaan terakhir untuk pengajuan ini
        $pemeriksaan = DB::table('pemeriksaan')
            ->where('id_penugasan', $penugasan->id_penugasan)
            ->orderBy('id_pemeriksaan', 'desc')
            ->first();

        // Ambil daftar catatan_perbaikan yang harus diperbaiki
        $catatanList = DB::table('catatan_perbaikan')
            ->join('pemeriksaan', 'catatan_perbaikan.id_pemeriksaan', '=', 'pemeriksaan.id_pemeriksaan')
            ->where('pemeriksaan.id_penugasan', $penugasan->id_penugasan)
            ->select('catatan_perbaikan.*')
            ->orderBy('catatan_perbaikan.id_catatan', 'asc')
            ->get();

        // Ambil daftar dokumen_revisi yang sudah diunggah untuk pengajuan ini
        $dokumenRevisiList = DB::table('dokumen_revisi')
            ->leftJoin('catatan_perbaikan', 'dokumen_revisi.id_catatan', '=', 'catatan_perbaikan.id_catatan')
            ->where('dokumen_revisi.id_pengajuan', $penugasan->id_pengajuan)
            ->select(
                'dokumen_revisi.*',
                'catatan_perbaikan.kategori_temuan',
                'catatan_perbaikan.instruksi_perbaikan'
            )
            ->orderBy('dokumen_revisi.id_dokumen_revisi', 'asc')
            ->get();

        // Hitung total dokumen revisi
        $totalDokumenRevisi = $dokumenRevisiList->count();

        // Dokumen aktif untuk preview panel kanan
        $selectedDocId = $request->query('doc');
        $activeDoc = null;
        if ($selectedDocId) {
            $activeDoc = $dokumenRevisiList->firstWhere('id_dokumen_revisi', $selectedDocId);
        }
        if (!$activeDoc && $dokumenRevisiList->isNotEmpty()) {
            $activeDoc = $dokumenRevisiList->first();
        }

        // Dokumen awal pengajuan (untuk tab arsip)
        $dokumenAwal = DB::table('dokumen')
            ->where('id_pengajuan', $penugasan->id_pengajuan)
            ->first();

        return view('auditor.dokumen-revisi', [
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'penugasan' => $penugasan,
            'firstProduk' => $firstProduk,
            'pemeriksaan' => $pemeriksaan,
            'catatanList' => $catatanList,
            'dokumenRevisiList' => $dokumenRevisiList,
            'totalDokumenRevisi' => $totalDokumenRevisi,
            'activeDoc' => $activeDoc,
            'dokumenAwal' => $dokumenAwal,
            'urlPemeriksaanUlang' => route('auditor.ulang.show', $penugasan->id_penugasan),
        ]);
    }

    /**
     * 2. Simpan Unggahan Dokumen Revisi (Frame 18.1 - 18.5)
     */
    public function store(Request $request, $id)
    {
        $user = Auth::user();

        // Hanya auditor pemilik penugasan yang boleh mengakses (Aturan #4)
        $penugasan = $this->getAuthorizedPenugasan($id, $user->id_user);

        if (!$penugasan) {
            return redirect()->route('auditor.penugasan')
                ->with('error', 'Akses ditolak atau penugasan tidak ditemukan.');
        }

        // Validasi server-side bahasa Indonesia (jenis dan ukuran file sesuai gambar)
        $validator = Validator::make($request->all(), [
            'id_catatan' => 'nullable|exists:catatan_perbaikan,id_catatan',
            'nama_dokumen' => 'nullable|string|max:150',
            'keterangan_revisi' => 'required|string',
            'file_dokumen' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // Maksimal 5 MB
        ], [
            'keterangan_revisi.required' => 'Keterangan revisi wajib diisi.',
            'file_dokumen.required' => 'Berkas dokumen revisi wajib dipilih.',
            'file_dokumen.mimes' => 'Format berkas tidak didukung. Pilih berkas PDF, JPG, atau PNG dengan ukuran maksimal 5 MB.',
            'file_dokumen.max' => 'Ukuran berkas melebihi batas maksimal 5 MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('auditor.revisi.show', $penugasan->id_penugasan)
                ->withErrors($validator)
                ->withInput()
                ->with('validation_error', true)
                ->with('validation_message', $validator->errors()->first());
        }

        try {
            $file = $request->file('file_dokumen');
            $originalName = $file->getClientOriginalName();
            $fileSizeKb = (int) round($file->getSize() / 1024);
            $fileSizeMbFormatted = number_format($fileSizeKb / 1024, 1, ',', '.') . ' MB';

            // Simpan file ke public/uploads/dokumen-revisi (JANGAN pakai storage:link)
            $destinationDir = public_path('uploads/dokumen-revisi');
            if (!file_exists($destinationDir)) {
                mkdir($destinationDir, 0755, true);
            }

            $sanitizedName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $originalName);
            $fileName = time() . '_' . $sanitizedName;
            $file->move($destinationDir, $fileName);
            $pathFile = 'uploads/dokumen-revisi/' . $fileName;

            $idCatatan = $request->input('id_catatan');
            $keterangan = trim($request->input('keterangan_revisi'));
            $namaDokumen = trim($request->input('nama_dokumen'));
            if (empty($namaDokumen)) {
                $namaDokumen = pathinfo($originalName, PATHINFO_FILENAME);
            }

            // Hitung revisi_ke berdasarkan dokumen revisi sebelumnya
            $maxRevisiKe = DB::table('dokumen_revisi')
                ->where('id_pengajuan', $penugasan->id_pengajuan)
                ->max('revisi_ke') ?? 0;
            $revisiKe = (int) $maxRevisiKe + 1;

            // Ambil id pemeriksaan aktif
            $pemeriksaan = DB::table('pemeriksaan')
                ->where('id_penugasan', $penugasan->id_penugasan)
                ->orderBy('id_pemeriksaan', 'desc')
                ->first();

            // Ambil dokumen awal jika ada
            $idDokumenAwal = DB::table('dokumen')
                ->where('id_pengajuan', $penugasan->id_pengajuan)
                ->value('id_dokumen');

            // Eksekusi dalam satu transaksi database (Aturan #3)
            $insertedDocId = null;
            DB::transaction(function () use (
                $penugasan, $user, $idCatatan, $idDokumenAwal, $revisiKe,
                $namaDokumen, $fileName, $pathFile, $fileSizeKb, $keterangan,
                $pemeriksaan, &$insertedDocId
            ) {
                // 1. Insert dokumen_revisi
                $insertedDocId = DB::table('dokumen_revisi')->insertGetId([
                    'id_pengajuan' => $penugasan->id_pengajuan,
                    'id_catatan' => !empty($idCatatan) ? $idCatatan : null,
                    'id_dokumen_awal' => $idDokumenAwal ?: null,
                    'id_user' => $user->id_user,
                    'revisi_ke' => $revisiKe,
                    'nama_dokumen' => $namaDokumen,
                    'nama_file' => $fileName,
                    'path_file' => $pathFile,
                    'ukuran_file' => $fileSizeKb,
                    'keterangan_revisi' => $keterangan,
                    'tanggal_diterima_lph' => Carbon::now(),
                    'tanggal_unggah' => Carbon::now(),
                    'status_dokumen_revisi' => 'Menunggu Pemeriksaan',
                ]);

                // 2. Ubah catatan_perbaikan.status_tindak_lanjut menjadi 'Revisi Diterima'
                if (!empty($idCatatan)) {
                    DB::table('catatan_perbaikan')
                        ->where('id_catatan', $idCatatan)
                        ->update(['status_tindak_lanjut' => 'Revisi Diterima']);
                } else {
                    // Jika catatan tidak dipilih spesifik, perbarui catatan perbaikan yang terkait
                    DB::table('catatan_perbaikan')
                        ->join('pemeriksaan', 'catatan_perbaikan.id_pemeriksaan', '=', 'pemeriksaan.id_pemeriksaan')
                        ->where('pemeriksaan.id_penugasan', $penugasan->id_penugasan)
                        ->whereIn('catatan_perbaikan.status_tindak_lanjut', ['Menunggu Perbaikan', 'Dalam Perbaikan'])
                        ->update(['catatan_perbaikan.status_tindak_lanjut' => 'Revisi Diterima']);
                }

                // 3. Insert riwayat_revisi dengan jenis_entri 'Dokumen Revisi'
                DB::table('riwayat_revisi')->insert([
                    'id_pengajuan' => $penugasan->id_pengajuan,
                    'id_catatan' => !empty($idCatatan) ? $idCatatan : null,
                    'id_dokumen_revisi' => $insertedDocId,
                    'id_pemeriksaan' => $pemeriksaan->id_pemeriksaan ?? null,
                    'id_user' => $user->id_user,
                    'putaran_revisi' => $revisiKe,
                    'jenis_entri' => 'Dokumen Revisi',
                    'ringkasan' => 'Dokumen revisi diterima: ' . $namaDokumen,
                    'status_tahap' => 'Diterima dan disimpan',
                    'waktu_dicatat' => Carbon::now(),
                ]);

                // 4. Status pengajuan tetap 'Perlu Perbaikan'
                DB::table('pengajuan')
                    ->where('id_pengajuan', $penugasan->id_pengajuan)
                    ->update([
                        'status_pengajuan' => 'Perlu Perbaikan',
                        'updated_at' => Carbon::now(),
                    ]);
            });

            // 5. Setelah transaksi, buat notifikasi untuk Admin LPH di blok try-catch terpisah (Aturan #3)
            $warningNotif = null;
            try {
                $idAdmin = $penugasan->id_admin ?? DB::table('users')->where('role', 'Admin LPH')->value('id_user') ?? 1;

                DB::table('notifikasi')->insert([
                    'id_penerima' => $idAdmin,
                    'id_pengajuan' => $penugasan->id_pengajuan,
                    'kategori' => 'Dokumen Revisi Diterima',
                    'judul' => 'Dokumen revisi diterima',
                    'isi' => 'Dokumen revisi untuk ' . $penugasan->nomor_pengajuan . ' (' . $namaDokumen . ') telah diunggah oleh auditor.',
                    'waktu_dibuat' => Carbon::now(),
                    'sudah_dibaca' => 0,
                    'status_pengiriman' => 'Terkirim',
                    'waktu_dikirim' => Carbon::now(),
                ]);
            } catch (\Throwable $notifEx) {
                // Notifikasi gagal: data tetap tersimpan, tampilkan peringatan
                $warningNotif = 'Dokumen revisi berhasil disimpan, namun pembuatan notifikasi Admin LPH mengalami kendala.';
            }

            // Data untuk Modal Berhasil (Frame 18.3)
            $uploadedFileInfo = [
                'nama_file' => $sanitizedName,
                'ukuran' => $fileSizeMbFormatted,
                'auditor' => $user->nama,
                'waktu' => self::formatTanggalIndonesia(Carbon::now()) . ', ' . Carbon::now()->format('H.i') . ' WIB',
            ];

            $redirect = redirect()->route('auditor.revisi.show', [
                'id' => $penugasan->id_penugasan,
                'doc' => $insertedDocId,
            ])
            ->with('upload_success', true)
            ->with('uploaded_info', $uploadedFileInfo)
            ->with('success', 'Dokumen revisi berhasil diunggah.');

            if ($warningNotif) {
                $redirect->with('warning_notif', $warningNotif);
            }

            return $redirect;

        } catch (\Throwable $e) {
            // Tangkap error database dan tampilkan banner gagal dengan tombol "Coba Unggah Lagi" (Aturan #4, Frame 18.5)
            return redirect()->route('auditor.revisi.show', $penugasan->id_penugasan)
                ->withInput()
                ->with('upload_failed', true)
                ->with('db_error', 'Koneksi terputus. Berkas dan keterangan tetap tersedia untuk dicoba lagi.');
        }
    }
}
