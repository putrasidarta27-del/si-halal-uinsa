<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PenugasanController extends Controller
{
    /**
     * Helper to get unread notification count for sidebar badge.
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
     * 1. Daftar Penugasan Auditor (Frame 07 & Frame 07.5)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        $search = trim($request->query('search', ''));
        $statusFilter = trim($request->query('status_penugasan', ''));

        // Query pengajuan bergabung dengan pelaku usaha, pembayaran, penugasan, auditor, dan produk
        $query = DB::table('pengajuan')
            ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
            ->leftJoin('pembayaran', 'pengajuan.id_pengajuan', '=', 'pembayaran.id_pengajuan')
            ->leftJoin('penugasan', 'pengajuan.id_pengajuan', '=', 'penugasan.id_pengajuan')
            ->leftJoin('users as auditor', 'penugasan.id_auditor', '=', 'auditor.id_user')
            ->select(
                'pengajuan.id_pengajuan',
                'pengajuan.nomor_pengajuan',
                'pengajuan.tanggal_pengajuan',
                'pengajuan.status_pengajuan',
                'pelaku_usaha.nama_usaha',
                'pembayaran.status_pembayaran',
                'penugasan.id_penugasan',
                'penugasan.id_auditor',
                'penugasan.tanggal_penugasan',
                'auditor.nama as nama_auditor',
                DB::raw("(SELECT nama_produk FROM produk WHERE produk.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as nama_produk")
            );

        // Filter pencarian: nomor pengajuan, nama pelaku usaha, atau nama auditor
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('pengajuan.nomor_pengajuan', 'LIKE', '%' . $search . '%')
                  ->orWhere('pelaku_usaha.nama_usaha', 'LIKE', '%' . $search . '%')
                  ->orWhere('auditor.nama', 'LIKE', '%' . $search . '%');
            });
        }

        $allPengajuan = $query
            ->orderBy('pengajuan.tanggal_pengajuan', 'desc')
            ->orderBy('pengajuan.id_pengajuan', 'desc')
            ->get();

        // Hitung status penugasan untuk tiap pengajuan
        $items = $allPengajuan->map(function ($p) {
            if (!empty($p->id_penugasan)) {
                $p->status_penugasan_label = 'Ditugaskan';
            } elseif ($p->status_pembayaran === 'Terverifikasi') {
                $p->status_penugasan_label = 'Siap Ditugaskan';
            } else {
                $p->status_penugasan_label = 'Tertunda';
            }
            return $p;
        });

        // Filter status penugasan jika dipilih
        if (!empty($statusFilter) && $statusFilter !== 'Semua status penugasan') {
            $items = $items->filter(function ($item) use ($statusFilter) {
                return $item->status_penugasan_label === $statusFilter;
            });
        }

        // Hitung statistik untuk 3 kartu ringkasan
        // 1. Siap ditugaskan: pembayaran Terverifikasi dan belum punya penugasan
        $statSiapDitugaskan = DB::table('pengajuan')
            ->join('pembayaran', 'pengajuan.id_pengajuan', '=', 'pembayaran.id_pengajuan')
            ->leftJoin('penugasan', 'pengajuan.id_pengajuan', '=', 'penugasan.id_pengajuan')
            ->where('pembayaran.status_pembayaran', 'Terverifikasi')
            ->whereNull('penugasan.id_penugasan')
            ->count();

        // 2. Sudah ditugaskan: penugasan tidak null
        $statSudahDitugaskan = DB::table('penugasan')->count();

        // 3. Jumlah auditor aktif
        $statJumlahAuditor = DB::table('users')
            ->where('role', 'Auditor')
            ->where('status_aktif', 1)
            ->count();

        $statAuditorTersedia = DB::table('users')
            ->where('role', 'Auditor')
            ->where('status_aktif', 1)
            ->where('ketersediaan', 'Tersedia')
            ->count();

        // Pagination
        $page = (int)$request->input('page', 1);
        $perPage = 10;
        $totalItems = $items->count();
        $paginatedItems = new \Illuminate\Pagination\LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $totalItems,
            $perPage,
            $page,
            ['path' => route('admin.penugasan'), 'query' => $request->query()]
        );

        return view('admin.penugasan', [
            'viewMode' => 'index',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'pengajuanList' => $paginatedItems,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'statSiapDitugaskan' => $statSiapDitugaskan,
            'statSudahDitugaskan' => $statSudahDitugaskan,
            'statJumlahAuditor' => $statJumlahAuditor,
            'statAuditorTersedia' => $statAuditorTersedia,
            'totalPengajuan' => $allPengajuan->count(),
        ]);
    }

    /**
     * 2. Detail Pengajuan (Frame 07.1)
     */
    public function show($id)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        $pengajuan = DB::table('pengajuan')->where('id_pengajuan', $id)->first();
        if (!$pengajuan) {
            return redirect()->route('admin.penugasan')->with('error', 'Data pengajuan tidak ditemukan.');
        }

        // Jika sudah memiliki penugasan, arahkan langsung ke halaman detail penugasan
        $penugasan = DB::table('penugasan')->where('id_pengajuan', $id)->first();
        if ($penugasan) {
            return redirect()->route('admin.penugasan.detail', $id);
        }

        $pelaku = DB::table('pelaku_usaha')->where('id_pelaku_usaha', $pengajuan->id_pelaku_usaha)->first();
        $pembayaran = DB::table('pembayaran')->where('id_pengajuan', $id)->first();
        $produk = DB::table('produk')->where('id_pengajuan', $id)->first();

        return view('admin.penugasan', [
            'viewMode' => 'show',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'pengajuan' => $pengajuan,
            'pelaku' => $pelaku,
            'pembayaran' => $pembayaran,
            'produk' => $produk,
        ]);
    }

    /**
     * 3. Form Pilih Auditor (Frame 07.2 & Modal Frame 07.3)
     */
    public function chooseAuditor($id)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        $pengajuan = DB::table('pengajuan')->where('id_pengajuan', $id)->first();
        if (!$pengajuan) {
            return redirect()->route('admin.penugasan')->with('error', 'Data pengajuan tidak ditemukan.');
        }

        // Cek jika sudah ditugaskan
        $existing = DB::table('penugasan')->where('id_pengajuan', $id)->first();
        if ($existing) {
            return redirect()->route('admin.penugasan.detail', $id);
        }

        $pelaku = DB::table('pelaku_usaha')->where('id_pelaku_usaha', $pengajuan->id_pelaku_usaha)->first();
        $pembayaran = DB::table('pembayaran')->where('id_pengajuan', $id)->first();

        // Validasi pembayaran harus Terverifikasi
        if (!$pembayaran || $pembayaran->status_pembayaran !== 'Terverifikasi') {
            return redirect()->route('admin.penugasan')->with('error', 'Hanya pengajuan dengan pembayaran Terverifikasi yang dapat ditugaskan.');
        }

        $produk = DB::table('produk')->where('id_pengajuan', $id)->first();

        // Ambil daftar auditor aktif beserta hitungan beban tugas aktif
        $auditors = DB::table('users')
            ->where('role', 'Auditor')
            ->where('status_aktif', 1)
            ->where('status_verifikasi', 'Disetujui')
            ->get()
            ->map(function ($auditor) {
                $bebanTugas = DB::table('penugasan')
                    ->where('id_auditor', $auditor->id_user)
                    ->where('status_penugasan', 'Ditugaskan')
                    ->count();

                $auditor->beban_tugas_aktif = $bebanTugas;
                return $auditor;
            });

        return view('admin.penugasan', [
            'viewMode' => 'choose',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'pengajuan' => $pengajuan,
            'pelaku' => $pelaku,
            'pembayaran' => $pembayaran,
            'produk' => $produk,
            'auditors' => $auditors,
        ]);
    }

    /**
     * 4. Simpan Penugasan Auditor (Transaksi DB, Trigger Exception, Notifikasi Terpisah)
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'id_auditor' => ['required', 'exists:users,id_user'],
            'catatan_penugasan' => ['nullable', 'string'],
        ], [
            'id_auditor.required' => 'Auditor wajib dipilih.',
            'id_auditor.exists' => 'Auditor yang dipilih tidak valid.',
        ]);

        try {
            DB::beginTransaction();

            $pengajuan = DB::table('pengajuan')->where('id_pengajuan', $id)->lockForUpdate()->first();
            if (!$pengajuan) {
                throw new \Exception('Data pengajuan tidak ditemukan.');
            }

            // Validasi status pembayaran
            $pembayaran = DB::table('pembayaran')->where('id_pengajuan', $id)->first();
            if (!$pembayaran || $pembayaran->status_pembayaran !== 'Terverifikasi') {
                throw new \Exception('Pembayaran belum Terverifikasi: pengajuan belum dapat ditugaskan.');
            }

            // Validasi duplikasi penugasan
            $existing = DB::table('penugasan')->where('id_pengajuan', $id)->first();
            if ($existing) {
                throw new \Exception('Pengajuan ini sudah ditugaskan kepada auditor sebelumnya.');
            }

            $idAuditor = $request->input('id_auditor');
            $auditor = DB::table('users')->where('id_user', $idAuditor)->first();
            if (!$auditor || $auditor->role !== 'Auditor') {
                throw new \Exception('Pengguna yang dipilih bukan seorang Auditor.');
            }

            $catatan = $request->input('catatan_penugasan');

            // 1. Insert penugasan
            DB::table('penugasan')->insert([
                'id_pengajuan' => $id,
                'id_auditor' => $idAuditor,
                'id_admin' => Auth::id(),
                'tanggal_penugasan' => now(),
                'catatan_penugasan' => $catatan,
                'status_penugasan' => 'Ditugaskan',
            ]);

            // 2. Ubah pengajuan.status_pengajuan menjadi 'Ditugaskan'
            $statusLama = $pengajuan->status_pengajuan;
            DB::table('pengajuan')->where('id_pengajuan', $id)->update([
                'status_pengajuan' => 'Ditugaskan',
                'updated_at' => now(),
            ]);

            // 3. Catat riwayat_status
            DB::table('riwayat_status')->insert([
                'id_pengajuan' => $id,
                'id_user' => Auth::id(),
                'status_lama' => $statusLama,
                'status_baru' => 'Ditugaskan',
                'waktu_perubahan' => now(),
                'keterangan' => 'Penugasan auditor: ' . $auditor->nama,
            ]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            $msg = $e->getMessage();
            if (str_contains($msg, 'uq_penugasan_pengajuan') || str_contains($msg, 'Duplicate entry')) {
                $msg = 'Pengajuan ini sudah ditugaskan kepada auditor sebelumnya.';
            } elseif (str_contains($msg, 'Pembayaran belum Terverifikasi')) {
                $msg = 'Pembayaran belum Terverifikasi. Pengajuan belum dapat ditugaskan kepada auditor.';
            }
            return redirect()->back()->withInput()->with('error', $msg);
        }

        // 5. Blok try-catch TERPISAH untuk pembuatan notifikasi auditor
        $notifFailed = false;
        try {
            DB::table('notifikasi')->insert([
                'id_penerima' => $idAuditor,
                'id_pengajuan' => $id,
                'kategori' => 'Penugasan Auditor',
                'judul' => 'Penugasan Baru: ' . $pengajuan->nomor_pengajuan,
                'isi' => 'Anda telah ditugaskan untuk melakukan pemeriksaan pengajuan ' . $pengajuan->nomor_pengajuan . '.',
                'waktu_dibuat' => now(),
                'sudah_dibaca' => 0,
                'status_pengiriman' => 'Terkirim',
                'waktu_dikirim' => now(),
                'email_tujuan' => $auditor->email ?? null,
            ]);
        } catch (\Throwable $ne) {
            $notifFailed = true;
        }

        if ($notifFailed) {
            return redirect()->route('admin.penugasan.detail', $id)
                ->with('action_status', 'saved')
                ->with('notif_warning', 'Notifikasi belum terkirim kepada auditor. Penugasan tetap aktif; silakan kirim ulang.');
        }

        return redirect()->route('admin.penugasan.detail', $id)
            ->with('action_status', 'saved')
            ->with('success', 'Auditor telah ditetapkan. Notifikasi penugasan berhasil dikirim.');
    }

    /**
     * 5. Detail Penugasan (Frame 07.4 & Frame 07.6)
     */
    public function detailPenugasan($id)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        $pengajuan = DB::table('pengajuan')->where('id_pengajuan', $id)->first();
        if (!$pengajuan) {
            return redirect()->route('admin.penugasan')->with('error', 'Data pengajuan tidak ditemukan.');
        }

        $penugasan = DB::table('penugasan')->where('id_pengajuan', $id)->first();
        if (!$penugasan) {
            return redirect()->route('admin.penugasan.show', $id);
        }

        $pelaku = DB::table('pelaku_usaha')->where('id_pelaku_usaha', $pengajuan->id_pelaku_usaha)->first();
        $pembayaran = DB::table('pembayaran')->where('id_pengajuan', $id)->first();
        $produk = DB::table('produk')->where('id_pengajuan', $id)->first();
        $auditorUser = DB::table('users')->where('id_user', $penugasan->id_auditor)->first();
        $adminUser = DB::table('users')->where('id_user', $penugasan->id_admin)->first();

        // Hitung beban tugas aktif auditor yang ditugaskan
        $bebanTugasAuditor = DB::table('penugasan')
            ->where('id_auditor', $penugasan->id_auditor)
            ->where('status_penugasan', 'Ditugaskan')
            ->count();

        // Ambil notifikasi terkait
        $latestNotif = DB::table('notifikasi')
            ->where('id_pengajuan', $id)
            ->where('kategori', 'Penugasan Auditor')
            ->orderBy('id_notifikasi', 'desc')
            ->first();

        return view('admin.penugasan', [
            'viewMode' => 'detail',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'pengajuan' => $pengajuan,
            'pelaku' => $pelaku,
            'pembayaran' => $pembayaran,
            'produk' => $produk,
            'penugasan' => $penugasan,
            'auditorUser' => $auditorUser,
            'adminUser' => $adminUser,
            'bebanTugasAuditor' => $bebanTugasAuditor,
            'latestNotif' => $latestNotif,
        ]);
    }

    /**
     * Kirim ulang notifikasi penugasan auditor jika sebelumnya gagal (Frame 07.6).
     */
    public function resendNotification($id)
    {
        $penugasan = DB::table('penugasan')->where('id_penugasan', $id)->first();
        if (!$penugasan) {
            return redirect()->route('admin.penugasan')->with('error', 'Data penugasan tidak ditemukan.');
        }

        $pengajuan = DB::table('pengajuan')->where('id_pengajuan', $penugasan->id_pengajuan)->first();
        $auditor = DB::table('users')->where('id_user', $penugasan->id_auditor)->first();

        try {
            DB::table('notifikasi')->insert([
                'id_penerima' => $penugasan->id_auditor,
                'id_pengajuan' => $penugasan->id_pengajuan,
                'kategori' => 'Penugasan Auditor',
                'judul' => 'Penugasan Baru: ' . ($pengajuan->nomor_pengajuan ?? 'Sertifikasi Halal'),
                'isi' => 'Anda telah ditugaskan untuk melakukan pemeriksaan pengajuan ' . ($pengajuan->nomor_pengajuan ?? '-') . '.',
                'waktu_dibuat' => now(),
                'sudah_dibaca' => 0,
                'status_pengiriman' => 'Terkirim',
                'waktu_dikirim' => now(),
                'email_tujuan' => $auditor->email ?? null,
            ]);

            return redirect()->route('admin.penugasan.detail', $penugasan->id_pengajuan)
                ->with('success', 'Notifikasi berhasil dikirimkan kepada auditor.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.penugasan.detail', $penugasan->id_pengajuan)
                ->with('notif_warning', 'Pengiriman notifikasi masih gagal. Silakan coba beberapa saat lagi.');
        }
    }
}
