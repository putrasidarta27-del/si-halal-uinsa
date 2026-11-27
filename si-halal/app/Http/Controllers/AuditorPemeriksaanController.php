<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class AuditorPemeriksaanController extends Controller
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
     * Format tanggal panjang (mis. 21 November 2026)
     */
    public static function formatTanggalPanjang($date)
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
                'pelaku_usaha.id_pelaku_usaha',
                'pelaku_usaha.nama_usaha',
                'pelaku_usaha.nama_penanggung_jawab',
                'pelaku_usaha.nib',
                'pelaku_usaha.skala_usaha',
                'pelaku_usaha.email as email_usaha',
                'pelaku_usaha.no_telepon as no_telepon_usaha',
                'pelaku_usaha.alamat as alamat_usaha'
            )
            ->first();
    }

    /**
     * 1. Mulai Pemeriksaan (dari tombol Mulai Pemeriksaan di detail penugasan)
     */
    public function start(Request $request, $id)
    {
        $user = Auth::user();
        $penugasan = $this->getAuthorizedPenugasan($id, $user->id_user);

        if (!$penugasan) {
            return redirect()->route('auditor.penugasan')->with('error', 'Penugasan tidak ditemukan atau Anda tidak memiliki akses.');
        }

        // Cek kelengkapan data & dokumen
        $incompleteDocsCount = DB::table('dokumen')
            ->where('id_pengajuan', $penugasan->id_pengajuan)
            ->whereIn('status_dokumen', ['Tidak Lengkap', 'Belum Tersedia', 'Perlu Diperbarui'])
            ->count();

        $totalDocs = DB::table('dokumen')
            ->where('id_pengajuan', $penugasan->id_pengajuan)
            ->count();

        if ($totalDocs === 0 || $incompleteDocsCount > 0) {
            return redirect()->route('auditor.penugasan.show', $penugasan->id_penugasan)
                ->with('error', 'Data atau dokumen belum lengkap. Pemeriksaan ditunda.');
        }

        // Cek apakah pemeriksaan putaran 1 sudah ada
        $existingPemeriksaan = DB::table('pemeriksaan')
            ->where('id_penugasan', $penugasan->id_penugasan)
            ->where('putaran_ke', 1)
            ->first();

        if ($existingPemeriksaan) {
            // Bila sudah ada, langsung arahkan ke halaman pemeriksaan
            return redirect()->route('auditor.pemeriksaan.show', $penugasan->id_penugasan);
        }

        // Buat baris pemeriksaan baru dalam 1 transaksi database
        DB::transaction(function () use ($penugasan, $user) {
            $idPemeriksaan = DB::table('pemeriksaan')->insertGetId([
                'id_penugasan' => $penugasan->id_penugasan,
                'putaran_ke' => 1,
                'tanggal_pemeriksaan' => Carbon::today(),
                'catatan_pemeriksaan' => null,
                'hasil_pemeriksaan' => 'Sesuai',
                'status_pemeriksaan' => 'Draf',
            ]);

            // Buat butir checklist bawaan
            $defaultChecklists = [
                ['kategori' => 'Dokumen', 'butir' => 'Nomor Induk Berusaha (NIB)'],
                ['kategori' => 'Dokumen', 'butir' => 'Daftar produk dan bahan'],
                ['kategori' => 'Dokumen', 'butir' => 'Diagram alur proses produksi'],
                ['kategori' => 'Dokumen', 'butir' => 'Manual Sistem Jaminan Produk Halal'],
                ['kategori' => 'Data Produk dan Bahan', 'butir' => 'Nama, merek, dan jenis produk sesuai'],
                ['kategori' => 'Data Produk dan Bahan', 'butir' => 'Komposisi dan daftar bahan sesuai'],
                ['kategori' => 'Data Produk dan Bahan', 'butir' => 'Produsen serta pemasok bahan sesuai'],
                ['kategori' => 'Data Produk dan Bahan', 'butir' => 'Proses produksi sesuai dokumen'],
            ];

            foreach ($defaultChecklists as $chk) {
                DB::table('checklist_pemeriksaan')->insert([
                    'id_pemeriksaan' => $idPemeriksaan,
                    'kategori' => $chk['kategori'],
                    'butir_pemeriksaan' => $chk['butir'],
                    'hasil' => 'Sesuai',
                    'keterangan' => null,
                ]);
            }

            // Ubah status pengajuan menjadi 'Sedang Diperiksa'
            $statusLama = $penugasan->status_pengajuan;
            DB::table('pengajuan')
                ->where('id_pengajuan', $penugasan->id_pengajuan)
                ->update([
                    'status_pengajuan' => 'Sedang Diperiksa',
                    'updated_at' => Carbon::now(),
                ]);

            // Catat riwayat status
            DB::table('riwayat_status')->insert([
                'id_pengajuan' => $penugasan->id_pengajuan,
                'id_user' => $user->id_user,
                'status_lama' => $statusLama,
                'status_baru' => 'Sedang Diperiksa',
                'waktu_perubahan' => Carbon::now(),
                'keterangan' => 'Auditor memulai pemeriksaan audit',
            ]);
        });

        return redirect()->route('auditor.pemeriksaan.show', $penugasan->id_penugasan);
    }

    /**
     * 2. Halaman Pemeriksaan Audit
     */
    public function show($id)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        $penugasan = $this->getAuthorizedPenugasan($id, $user->id_user);

        if (!$penugasan) {
            return redirect()->route('auditor.penugasan')
                ->with('error', 'Penugasan tidak ditemukan atau Anda tidak memiliki akses ke pengajuan ini.');
        }

        // Ambil pemeriksaan untuk penugasan ini (putaran_ke = 1)
        $pemeriksaan = DB::table('pemeriksaan')
            ->where('id_penugasan', $penugasan->id_penugasan)
            ->where('putaran_ke', 1)
            ->first();

        // Jika pemeriksaan belum dibuat tapi dokumen lengkap, inisialisasi draf otomatis
        if (!$pemeriksaan) {
            $idPemeriksaan = DB::table('pemeriksaan')->insertGetId([
                'id_penugasan' => $penugasan->id_penugasan,
                'putaran_ke' => 1,
                'tanggal_pemeriksaan' => Carbon::today(),
                'catatan_pemeriksaan' => null,
                'hasil_pemeriksaan' => 'Sesuai',
                'status_pemeriksaan' => 'Draf',
            ]);

            $defaultChecklists = [
                ['kategori' => 'Dokumen', 'butir' => 'Nomor Induk Berusaha (NIB)'],
                ['kategori' => 'Dokumen', 'butir' => 'Daftar produk dan bahan'],
                ['kategori' => 'Dokumen', 'butir' => 'Diagram alur proses produksi'],
                ['kategori' => 'Dokumen', 'butir' => 'Manual Sistem Jaminan Produk Halal'],
                ['kategori' => 'Data Produk dan Bahan', 'butir' => 'Nama, merek, dan jenis produk sesuai'],
                ['kategori' => 'Data Produk dan Bahan', 'butir' => 'Komposisi dan daftar bahan sesuai'],
                ['kategori' => 'Data Produk dan Bahan', 'butir' => 'Produsen serta pemasok bahan sesuai'],
                ['kategori' => 'Data Produk dan Bahan', 'butir' => 'Proses produksi sesuai dokumen'],
            ];

            foreach ($defaultChecklists as $chk) {
                DB::table('checklist_pemeriksaan')->insert([
                    'id_pemeriksaan' => $idPemeriksaan,
                    'kategori' => $chk['kategori'],
                    'butir_pemeriksaan' => $chk['butir'],
                    'hasil' => 'Sesuai',
                    'keterangan' => null,
                ]);
            }

            if ($penugasan->status_pengajuan !== 'Sedang Diperiksa') {
                $statusLama = $penugasan->status_pengajuan;
                DB::table('pengajuan')
                    ->where('id_pengajuan', $penugasan->id_pengajuan)
                    ->update([
                        'status_pengajuan' => 'Sedang Diperiksa',
                        'updated_at' => Carbon::now(),
                    ]);

                DB::table('riwayat_status')->insert([
                    'id_pengajuan' => $penugasan->id_pengajuan,
                    'id_user' => $user->id_user,
                    'status_lama' => $statusLama,
                    'status_baru' => 'Sedang Diperiksa',
                    'waktu_perubahan' => Carbon::now(),
                    'keterangan' => 'Auditor membuka dan memulai pemeriksaan audit',
                ]);
            }

            $pemeriksaan = DB::table('pemeriksaan')->where('id_pemeriksaan', $idPemeriksaan)->first();
        }

        // Ambil data checklist
        $allChecklist = DB::table('checklist_pemeriksaan')
            ->where('id_pemeriksaan', $pemeriksaan->id_pemeriksaan)
            ->get();

        $checklistDokumen = $allChecklist->where('kategori', 'Dokumen');
        $checklistProduk = $allChecklist->where('kategori', 'Data Produk dan Bahan');

        // Ambil data produk untuk ringkasan di kartu atas
        $produkList = DB::table('produk')
            ->where('id_pengajuan', $penugasan->id_pengajuan)
            ->get();

        $firstProduk = $produkList->first();

        return view('auditor.pemeriksaan', [
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'penugasan' => $penugasan,
            'pemeriksaan' => $pemeriksaan,
            'checklistDokumen' => $checklistDokumen,
            'checklistProduk' => $checklistProduk,
            'produkList' => $produkList,
            'firstProduk' => $firstProduk,
        ]);
    }

    /**
     * 3. Simpan Pemeriksaan sebagai Draf
     */
    public function saveDraft(Request $request, $id)
    {
        $user = Auth::user();
        $penugasan = $this->getAuthorizedPenugasan($id, $user->id_user);

        if (!$penugasan) {
            return redirect()->route('auditor.penugasan')
                ->with('error', 'Akses ditolak atau penugasan tidak ditemukan.');
        }

        $pemeriksaan = DB::table('pemeriksaan')
            ->where('id_penugasan', $penugasan->id_penugasan)
            ->where('putaran_ke', 1)
            ->first();

        if (!$pemeriksaan) {
            return redirect()->route('auditor.pemeriksaan.show', $penugasan->id_penugasan)
                ->with('error', 'Data pemeriksaan belum ditemukan.');
        }

        try {
            DB::transaction(function () use ($request, $pemeriksaan) {
                // Update catatan dan hasil pemeriksaan draf
                DB::table('pemeriksaan')
                    ->where('id_pemeriksaan', $pemeriksaan->id_pemeriksaan)
                    ->update([
                        'tanggal_pemeriksaan' => Carbon::today(),
                        'catatan_pemeriksaan' => $request->input('catatan_pemeriksaan'),
                        'hasil_pemeriksaan' => $request->input('hasil_pemeriksaan', 'Sesuai'),
                        'status_pemeriksaan' => 'Draf',
                    ]);

                // Update butir checklist
                $submittedChecklist = $request->input('checklist', []);
                $allChecklist = DB::table('checklist_pemeriksaan')
                    ->where('id_pemeriksaan', $pemeriksaan->id_pemeriksaan)
                    ->get();

                foreach ($allChecklist as $item) {
                    $hasilItem = isset($submittedChecklist[$item->id_checklist]) ? 'Sesuai' : 'Tidak Sesuai';
                    DB::table('checklist_pemeriksaan')
                        ->where('id_checklist', $item->id_checklist)
                        ->update(['hasil' => $hasilItem]);
                }
            });

            return redirect()->route('auditor.pemeriksaan.show', $penugasan->id_penugasan)
                ->with('success', 'Draf hasil pemeriksaan berhasil disimpan.');
        } catch (\Throwable $e) {
            return redirect()->route('auditor.pemeriksaan.show', $penugasan->id_penugasan)
                ->withInput()
                ->with('db_error', 'Hasil pemeriksaan gagal disimpan');
        }
    }

    /**
     * 4. Selesaikan Pemeriksaan (Status Final)
     */
    public function complete(Request $request, $id)
    {
        $user = Auth::user();
        $penugasan = $this->getAuthorizedPenugasan($id, $user->id_user);

        if (!$penugasan) {
            return redirect()->route('auditor.penugasan')
                ->with('error', 'Akses ditolak atau penugasan tidak ditemukan.');
        }

        $pemeriksaan = DB::table('pemeriksaan')
            ->where('id_penugasan', $penugasan->id_penugasan)
            ->where('putaran_ke', 1)
            ->first();

        if (!$pemeriksaan) {
            return redirect()->route('auditor.pemeriksaan.show', $penugasan->id_penugasan)
                ->with('error', 'Data pemeriksaan belum ditemukan.');
        }

        $hasil = $request->input('hasil_pemeriksaan', 'Sesuai');
        $catatan = trim($request->input('catatan_pemeriksaan', ''));

        // Validasi: Catatan wajib diisi untuk hasil Tidak Sesuai
        if ($hasil === 'Tidak Sesuai' && empty($catatan)) {
            return redirect()->route('auditor.pemeriksaan.show', $penugasan->id_penugasan)
                ->withInput()
                ->with('catatan_error', 'Catatan wajib diisi untuk hasil Tidak Sesuai.');
        }

        try {
            DB::transaction(function () use ($request, $penugasan, $pemeriksaan, $user, $hasil, $catatan) {
                // Update data pemeriksaan menjadi Final
                DB::table('pemeriksaan')
                    ->where('id_pemeriksaan', $pemeriksaan->id_pemeriksaan)
                    ->update([
                        'tanggal_pemeriksaan' => Carbon::today(),
                        'catatan_pemeriksaan' => $catatan,
                        'hasil_pemeriksaan' => $hasil,
                        'status_pemeriksaan' => 'Final',
                    ]);

                // Update checklist
                $submittedChecklist = $request->input('checklist', []);
                $allChecklist = DB::table('checklist_pemeriksaan')
                    ->where('id_pemeriksaan', $pemeriksaan->id_pemeriksaan)
                    ->get();

                foreach ($allChecklist as $item) {
                    $hasilItem = isset($submittedChecklist[$item->id_checklist]) ? 'Sesuai' : 'Tidak Sesuai';
                    DB::table('checklist_pemeriksaan')
                        ->where('id_checklist', $item->id_checklist)
                        ->update(['hasil' => $hasilItem]);
                }

                if ($hasil === 'Tidak Sesuai') {
                    // Ubah status pengajuan menjadi 'Perlu Perbaikan'
                    DB::table('pengajuan')
                        ->where('id_pengajuan', $penugasan->id_pengajuan)
                        ->update([
                            'status_pengajuan' => 'Perlu Perbaikan',
                            'updated_at' => Carbon::now(),
                        ]);

                    // Catat riwayat status
                    DB::table('riwayat_status')->insert([
                        'id_pengajuan' => $penugasan->id_pengajuan,
                        'id_user' => $user->id_user,
                        'status_lama' => 'Sedang Diperiksa',
                        'status_baru' => 'Perlu Perbaikan',
                        'waktu_perubahan' => Carbon::now(),
                        'keterangan' => 'Hasil pemeriksaan: Tidak Sesuai. Pengajuan perlu perbaikan.',
                    ]);
                }
            });

            if ($hasil === 'Sesuai') {
                return redirect()->route('auditor.laporan.create', $penugasan->id_penugasan)
                    ->with('success', 'Pemeriksaan selesai. Lanjutkan ke penyusunan laporan pemeriksaan.');
            } else {
                // Arahkan ke halaman Catatan Perbaikan pengajuan ini
                return redirect()->route('auditor.catatan.show', $penugasan->id_penugasan);
            }
        } catch (\Throwable $e) {
            return redirect()->route('auditor.pemeriksaan.show', $penugasan->id_penugasan)
                ->withInput()
                ->with('db_error', 'Hasil pemeriksaan gagal disimpan');
        }
    }
}
