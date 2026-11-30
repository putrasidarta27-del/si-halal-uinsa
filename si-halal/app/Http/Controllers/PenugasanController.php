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

        // Query pengajuan bergabung dengan pelaku usaha, pembayaran, dan auditor
        $query = DB::table('pengajuan')
            ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
            ->leftJoin('pembayaran', 'pengajuan.id_pengajuan', '=', 'pembayaran.id_pengajuan')
            ->select(
                'pengajuan.id_pengajuan',
                'pengajuan.nomor_pengajuan',
                'pengajuan.tanggal_pengajuan',
                'pengajuan.status_pengajuan',
                'pelaku_usaha.nama_usaha',
                'pembayaran.status_pembayaran',
                DB::raw("(SELECT p.id_penugasan FROM penugasan p WHERE p.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as id_penugasan"),
                DB::raw("(SELECT p.tanggal_penugasan FROM penugasan p WHERE p.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as tanggal_penugasan"),
                DB::raw("(SELECT GROUP_CONCAT(u.nama SEPARATOR ', ') FROM penugasan p JOIN users u ON p.id_auditor = u.id_user WHERE p.id_pengajuan = pengajuan.id_pengajuan) as nama_auditor"),
                DB::raw("(SELECT COUNT(p.id_penugasan) FROM penugasan p WHERE p.id_pengajuan = pengajuan.id_pengajuan) as total_auditor"),
                DB::raw("(SELECT nama_produk FROM produk WHERE produk.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as nama_produk")
            );

        // Filter pencarian: nomor pengajuan, nama pelaku usaha, atau nama auditor
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('pengajuan.nomor_pengajuan', 'LIKE', '%' . $search . '%')
                  ->orWhere('pelaku_usaha.nama_usaha', 'LIKE', '%' . $search . '%')
                  ->orWhereExists(function ($sq) use ($search) {
                      $sq->select(DB::raw(1))
                         ->from('penugasan')
                         ->join('users', 'penugasan.id_auditor', '=', 'users.id_user')
                         ->whereColumn('penugasan.id_pengajuan', 'pengajuan.id_pengajuan')
                         ->where('users.nama', 'LIKE', '%' . $search . '%');
                  });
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

        // 2. Sudah ditugaskan: ada record penugasan
        $statSudahDitugaskan = DB::table('penugasan')->distinct('id_pengajuan')->count('id_pengajuan');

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
     * 4. Simpan Penugasan Auditor (Mendukung Multi-Auditor, Transaksi DB, Notifikasi Terpisah)
     */
    public function store(Request $request, $id)
    {
        // Mendukung input array id_auditor[] maupun single id_auditor
        $inputAuditors = $request->input('id_auditor');
        if (!is_array($inputAuditors)) {
            $inputAuditors = !empty($inputAuditors) ? [$inputAuditors] : [];
        }

        $request->merge(['id_auditor' => $inputAuditors]);

        $request->validate([
            'id_auditor' => ['required', 'array', 'min:1'],
            'id_auditor.*' => ['required', 'exists:users,id_user'],
            'catatan_penugasan' => ['nullable', 'string'],
        ], [
            'id_auditor.required' => 'Pilih minimal satu auditor untuk ditugaskan.',
            'id_auditor.min' => 'Pilih minimal satu auditor untuk ditugaskan.',
            'id_auditor.*.exists' => 'Auditor yang dipilih tidak valid.',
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

            // Validasi jika pengajuan sudah memiliki penugasan
            $existingCount = DB::table('penugasan')->where('id_pengajuan', $id)->count();
            if ($existingCount > 0) {
                throw new \Exception('Pengajuan ini sudah memiliki penugasan auditor sebelumnya.');
            }

            $catatan = $request->input('catatan_penugasan');
            $assignedAuditors = [];

            // 1. Insert penugasan untuk setiap auditor yang dipilih
            foreach ($inputAuditors as $audId) {
                $auditor = DB::table('users')->where('id_user', $audId)->first();
                if (!$auditor || $auditor->role !== 'Auditor') {
                    throw new \Exception('Pengguna yang dipilih bukan seorang Auditor.');
                }

                DB::table('penugasan')->insert([
                    'id_pengajuan' => $id,
                    'id_auditor' => $audId,
                    'id_admin' => Auth::id(),
                    'tanggal_penugasan' => now(),
                    'catatan_penugasan' => $catatan,
                    'status_penugasan' => 'Ditugaskan',
                ]);

                $assignedAuditors[] = $auditor;
            }

            // 2. Ubah pengajuan.status_pengajuan menjadi 'Ditugaskan'
            $statusLama = $pengajuan->status_pengajuan;
            DB::table('pengajuan')->where('id_pengajuan', $id)->update([
                'status_pengajuan' => 'Ditugaskan',
                'updated_at' => now(),
            ]);

            // 3. Catat riwayat_status
            $auditorNames = collect($assignedAuditors)->pluck('nama')->implode(', ');
            DB::table('riwayat_status')->insert([
                'id_pengajuan' => $id,
                'id_user' => Auth::id(),
                'status_lama' => $statusLama,
                'status_baru' => 'Ditugaskan',
                'waktu_perubahan' => now(),
                'keterangan' => 'Penugasan auditor (' . count($assignedAuditors) . ' auditor): ' . $auditorNames,
            ]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            $msg = $e->getMessage();
            if (str_contains($msg, 'uq_penugasan_auditor') || str_contains($msg, 'Duplicate entry')) {
                $msg = 'Pengajuan ini sudah ditugaskan kepada auditor tersebut.';
            } elseif (str_contains($msg, 'Pembayaran belum Terverifikasi')) {
                $msg = 'Pembayaran belum Terverifikasi. Pengajuan belum dapat ditugaskan kepada auditor.';
            }
            return redirect()->back()->withInput()->with('error', $msg);
        }

        // 5. Blok try-catch TERPISAH untuk pembuatan notifikasi ke semua auditor terpilih
        $notifFailed = false;
        foreach ($assignedAuditors as $auditor) {
            try {
                DB::table('notifikasi')->insert([
                    'id_penerima' => $auditor->id_user,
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
        }

        $countStr = count($assignedAuditors) > 1 ? count($assignedAuditors) . ' auditor' : 'Auditor';
        if ($notifFailed) {
            return redirect()->route('admin.penugasan.detail', $id)
                ->with('action_status', 'saved')
                ->with('notif_warning', 'Notifikasi belum sepenuhnya terkirim ke semua auditor. Penugasan tetap aktif; silakan kirim ulang.');
        }

        return redirect()->route('admin.penugasan.detail', $id)
            ->with('action_status', 'saved')
            ->with('success', $countStr . ' telah ditetapkan. Notifikasi penugasan berhasil dikirim.');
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

        $penugasanList = DB::table('penugasan')
            ->join('users as auditor', 'penugasan.id_auditor', '=', 'auditor.id_user')
            ->where('penugasan.id_pengajuan', $id)
            ->select(
                'penugasan.*',
                'auditor.id_user as id_auditor_user',
                'auditor.nama as nama_auditor',
                'auditor.email as email_auditor',
                'auditor.kode_auditor',
                'auditor.keahlian',
                'auditor.ketersediaan'
            )
            ->get();

        if ($penugasanList->isEmpty()) {
            return redirect()->route('admin.penugasan.show', $id);
        }

        $pelaku = DB::table('pelaku_usaha')->where('id_pelaku_usaha', $pengajuan->id_pelaku_usaha)->first();
        $pembayaran = DB::table('pembayaran')->where('id_pengajuan', $id)->first();
        $produk = DB::table('produk')->where('id_pengajuan', $id)->first();
        
        $penugasan = $penugasanList->first();
        $auditorUser = (object)[
            'nama' => $penugasanList->first()->nama_auditor,
            'email' => $penugasanList->first()->email_auditor,
            'kode_auditor' => $penugasanList->first()->kode_auditor,
            'keahlian' => $penugasanList->first()->keahlian,
            'ketersediaan' => $penugasanList->first()->ketersediaan,
        ];
        $adminUser = DB::table('users')->where('id_user', $penugasan->id_admin)->first();

        // Hitung beban tugas untuk tiap auditor yang ditugaskan
        $penugasanList = $penugasanList->map(function ($item) {
            $item->beban_tugas_aktif = DB::table('penugasan')
                ->where('id_auditor', $item->id_auditor_user)
                ->where('status_penugasan', 'Ditugaskan')
                ->count();
            return $item;
        });

        $bebanTugasAuditor = $penugasanList->first()->beban_tugas_aktif ?? 0;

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
            'penugasanList' => $penugasanList,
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

        $allPenugasan = DB::table('penugasan')->where('id_pengajuan', $penugasan->id_pengajuan)->get();
        $pengajuan = DB::table('pengajuan')->where('id_pengajuan', $penugasan->id_pengajuan)->first();

        foreach ($allPenugasan as $tugas) {
            $auditor = DB::table('users')->where('id_user', $tugas->id_auditor)->first();
            try {
                DB::table('notifikasi')->insert([
                    'id_penerima' => $tugas->id_auditor,
                    'id_pengajuan' => $tugas->id_pengajuan,
                    'kategori' => 'Penugasan Auditor',
                    'judul' => 'Penugasan Baru: ' . ($pengajuan->nomor_pengajuan ?? 'Sertifikasi Halal'),
                    'isi' => 'Anda telah ditugaskan untuk melakukan pemeriksaan pengajuan ' . ($pengajuan->nomor_pengajuan ?? '-') . '.',
                    'waktu_dibuat' => now(),
                    'sudah_dibaca' => 0,
                    'status_pengiriman' => 'Terkirim',
                    'waktu_dikirim' => now(),
                    'email_tujuan' => $auditor->email ?? null,
                ]);
            } catch (\Throwable $e) {}
        }

        return redirect()->route('admin.penugasan.detail', $penugasan->id_pengajuan)
            ->with('action_status', 'saved')
            ->with('success', 'Notifikasi penugasan berhasil dikirim ulang ke auditor.');
    }
}
