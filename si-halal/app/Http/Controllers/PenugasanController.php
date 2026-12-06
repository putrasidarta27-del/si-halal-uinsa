<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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
            ->where('status_verifikasi', 'Disetujui')
            ->count();

        $statAuditorTersedia = DB::table('users')
            ->where('role', 'Auditor')
            ->where('status_aktif', 1)
            ->where('status_verifikasi', 'Disetujui')
            ->where(function ($query) {
                $query->where('ketersediaan', 'Tersedia')
                    ->orWhereNull('ketersediaan');
            })
            ->count();

        $auditorList = DB::table('users')
            ->where('role', 'Auditor')
            ->where('status_aktif', 1)
            ->where('status_verifikasi', 'Disetujui')
            ->select(
                'id_user',
                'nama',
                'email',
                'kode_auditor',
                'keahlian',
                'ketersediaan',
                DB::raw("(SELECT COUNT(*) FROM penugasan WHERE penugasan.id_auditor = users.id_user AND penugasan.status_penugasan = 'Ditugaskan') as beban_tugas_aktif")
            )
            ->orderBy('nama')
            ->get();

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
            'auditorList' => $auditorList,
            'totalPengajuan' => $allPengajuan->count(),
        ]);
    }

    public function updateAuditorAvailability(Request $request, $auditorId)
    {
        $validated = $request->validate([
            'ketersediaan' => ['required', Rule::in(['Tersedia', 'Tidak Tersedia'])],
        ]);

        $auditor = DB::table('users')
            ->where('id_user', $auditorId)
            ->where('role', 'Auditor')
            ->where('status_aktif', 1)
            ->where('status_verifikasi', 'Disetujui')
            ->first();

        if (!$auditor) {
            return redirect()->route('admin.penugasan')
                ->with('error', 'Auditor aktif yang sudah disetujui tidak ditemukan.');
        }

        DB::table('users')
            ->where('id_user', $auditorId)
            ->update(['ketersediaan' => $validated['ketersediaan']]);

        return redirect()->route('admin.penugasan')
            ->with('success', 'Status ketersediaan ' . $auditor->nama . ' berhasil diperbarui.');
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

        $pelaku = DB::table('pelaku_usaha')->where('id_pelaku_usaha', $pengajuan->id_pelaku_usaha)->first();
        $pembayaran = DB::table('pembayaran')->where('id_pengajuan', $id)->first();

        // Validasi pembayaran harus Terverifikasi
        if (!$pembayaran || $pembayaran->status_pembayaran !== 'Terverifikasi') {
            return redirect()->route('admin.penugasan')->with('error', 'Hanya pengajuan dengan pembayaran Terverifikasi yang dapat ditugaskan.');
        }

        $produk = DB::table('produk')->where('id_pengajuan', $id)->first();

        $existingAuditorIds = DB::table('penugasan')
            ->where('id_pengajuan', $id)
            ->pluck('id_auditor')
            ->map(fn ($auditorId) => (int) $auditorId);

        // Ambil auditor aktif yang belum ditugaskan ke pengajuan ini.
        $auditors = DB::table('users')
            ->where('role', 'Auditor')
            ->where('status_aktif', 1)
            ->where('status_verifikasi', 'Disetujui')
            ->when($existingAuditorIds->isNotEmpty(), function ($query) use ($existingAuditorIds) {
                $query->whereNotIn('id_user', $existingAuditorIds);
            })
            ->get()
            ->map(function ($auditor) {
                $bebanTugas = DB::table('penugasan')
                    ->where('id_auditor', $auditor->id_user)
                    ->where('status_penugasan', 'Ditugaskan')
                    ->count();

                $auditor->beban_tugas_aktif = $bebanTugas;
                return $auditor;
            })
            ->sortBy(function ($auditor) {
                return ($auditor->ketersediaan ?? 'Tersedia') === 'Tersedia' ? 0 : 1;
            })
            ->values();
        $availableAuditorCount = $auditors
            ->filter(function ($auditor) {
                return ($auditor->ketersediaan ?? 'Tersedia') === 'Tersedia';
            })
            ->count();

        return view('admin.penugasan', [
            'viewMode' => 'choose',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'pengajuan' => $pengajuan,
            'pelaku' => $pelaku,
            'pembayaran' => $pembayaran,
            'produk' => $produk,
            'auditors' => $auditors,
            'availableAuditorCount' => $availableAuditorCount,
            'assignedAuditorCount' => $existingAuditorIds->count(),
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
            'id_auditor.*' => ['required', 'distinct', 'exists:users,id_user'],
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

            $catatan = $request->input('catatan_penugasan');
            $assignedAuditors = [];

            // Tambahkan auditor baru tanpa mengulang penugasan yang sudah ada.
            foreach ($inputAuditors as $audId) {
                $alreadyAssigned = DB::table('penugasan')
                    ->where('id_pengajuan', $id)
                    ->where('id_auditor', $audId)
                    ->exists();
                if ($alreadyAssigned) {
                    throw new \Exception('Auditor yang dipilih sudah ditugaskan pada pengajuan ini. Pilih auditor lain.');
                }

                $auditor = DB::table('users')->where('id_user', $audId)->first();
                if (!$auditor || $auditor->role !== 'Auditor') {
                    throw new \Exception('Pengguna yang dipilih bukan seorang Auditor.');
                }
                if (
                    !$auditor->status_aktif
                    || $auditor->status_verifikasi !== 'Disetujui'
                    || ($auditor->ketersediaan ?? 'Tersedia') !== 'Tersedia'
                ) {
                    throw new \Exception('Auditor yang dipilih tidak tersedia untuk penugasan baru.');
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

    public function updateAuditor(Request $request, $id, $assignmentId)
    {
        $validated = $request->validate([
            'id_auditor' => ['required', 'integer', 'exists:users,id_user'],
        ]);

        $result = DB::transaction(function () use ($validated, $id, $assignmentId) {
            $assignment = DB::table('penugasan')
                ->where('id_pengajuan', $id)
                ->where('id_penugasan', $assignmentId)
                ->lockForUpdate()
                ->first();

            if (!$assignment) {
                throw ValidationException::withMessages([
                    'assignment' => 'Data penugasan tidak ditemukan.',
                ]);
            }

            $this->assertAssignmentCanBeChanged($assignment);

            if ((int) $assignment->id_auditor === (int) $validated['id_auditor']) {
                return 'unchanged';
            }

            $newAuditor = DB::table('users')
                ->where('id_user', $validated['id_auditor'])
                ->where('role', 'Auditor')
                ->where('status_aktif', 1)
                ->where('status_verifikasi', 'Disetujui')
                ->where(function ($query) {
                    $query->where('ketersediaan', 'Tersedia')
                        ->orWhereNull('ketersediaan');
                })
                ->first();

            if (!$newAuditor) {
                throw ValidationException::withMessages([
                    'id_auditor' => 'Auditor pengganti harus aktif, disetujui, dan tersedia.',
                ]);
            }

            $duplicate = DB::table('penugasan')
                ->where('id_pengajuan', $id)
                ->where('id_auditor', $newAuditor->id_user)
                ->where('id_penugasan', '!=', $assignmentId)
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'id_auditor' => 'Auditor tersebut sudah ditugaskan pada pengajuan ini.',
                ]);
            }

            $pengajuan = DB::table('pengajuan')->where('id_pengajuan', $id)->first();
            $oldAuditor = DB::table('users')->where('id_user', $assignment->id_auditor)->first();

            DB::table('penugasan')
                ->where('id_penugasan', $assignmentId)
                ->update([
                    'id_auditor' => $newAuditor->id_user,
                    'id_admin' => Auth::id(),
                    'tanggal_penugasan' => now(),
                ]);

            DB::table('riwayat_status')->insert([
                'id_pengajuan' => $id,
                'id_user' => Auth::id(),
                'status_lama' => $pengajuan->status_pengajuan,
                'status_baru' => $pengajuan->status_pengajuan,
                'waktu_perubahan' => now(),
                'keterangan' => 'Auditor penugasan diubah dari ' . $oldAuditor->nama . ' menjadi ' . $newAuditor->nama . '.',
            ]);

            $this->notifyAssignmentAuditor(
                $oldAuditor,
                $pengajuan,
                'Perubahan Penugasan: ' . $pengajuan->nomor_pengajuan,
                'Penugasan Anda untuk pengajuan ' . $pengajuan->nomor_pengajuan . ' telah dialihkan kepada auditor lain.'
            );
            $this->notifyAssignmentAuditor(
                $newAuditor,
                $pengajuan,
                'Penugasan Baru: ' . $pengajuan->nomor_pengajuan,
                'Anda ditugaskan untuk melakukan pemeriksaan pengajuan ' . $pengajuan->nomor_pengajuan . '.'
            );

            return 'updated';
        });

        $message = $result === 'unchanged'
            ? 'Auditor tidak berubah.'
            : 'Auditor penugasan berhasil diperbarui.';

        return redirect()->route('admin.penugasan.detail', $id)
            ->with('assignment_success', $message);
    }

    public function deleteAuditor($id, $assignmentId)
    {
        $remainingAssignments = DB::transaction(function () use ($id, $assignmentId) {
            $assignment = DB::table('penugasan')
                ->where('id_pengajuan', $id)
                ->where('id_penugasan', $assignmentId)
                ->lockForUpdate()
                ->first();

            if (!$assignment) {
                throw ValidationException::withMessages([
                    'assignment' => 'Data penugasan tidak ditemukan.',
                ]);
            }

            $this->assertAssignmentCanBeChanged($assignment);

            $pengajuan = DB::table('pengajuan')
                ->where('id_pengajuan', $id)
                ->lockForUpdate()
                ->first();
            $auditor = DB::table('users')->where('id_user', $assignment->id_auditor)->first();

            DB::table('penugasan')->where('id_penugasan', $assignmentId)->delete();

            $remainingAssignments = DB::table('penugasan')
                ->where('id_pengajuan', $id)
                ->count();

            if ($remainingAssignments === 0) {
                DB::table('pengajuan')->where('id_pengajuan', $id)->update([
                    'status_pengajuan' => 'Menunggu Verifikasi',
                ]);
            }

            DB::table('riwayat_status')->insert([
                'id_pengajuan' => $id,
                'id_user' => Auth::id(),
                'status_lama' => $pengajuan->status_pengajuan,
                'status_baru' => $remainingAssignments === 0 ? 'Menunggu Verifikasi' : $pengajuan->status_pengajuan,
                'waktu_perubahan' => now(),
                'keterangan' => 'Penugasan auditor ' . $auditor->nama . ' dihapus oleh Admin.',
            ]);

            $this->notifyAssignmentAuditor(
                $auditor,
                $pengajuan,
                'Penugasan Dibatalkan: ' . $pengajuan->nomor_pengajuan,
                'Penugasan Anda untuk pengajuan ' . $pengajuan->nomor_pengajuan . ' telah dibatalkan oleh Admin.'
            );

            return $remainingAssignments;
        });

        $destination = $remainingAssignments > 0
            ? 'admin.penugasan.detail'
            : 'admin.penugasan.show';

        return redirect()->route($destination, $id)
            ->with('assignment_success', 'Penugasan auditor berhasil dihapus.');
    }

    private function assertAssignmentCanBeChanged(object $assignment): void
    {
        if ($assignment->status_penugasan !== 'Ditugaskan') {
            throw ValidationException::withMessages([
                'assignment' => 'Penugasan yang sudah selesai tidak dapat diubah atau dihapus.',
            ]);
        }

        $hasInspection = DB::table('pemeriksaan')
            ->where('id_penugasan', $assignment->id_penugasan)
            ->exists();
        $hasReport = DB::table('laporan')
            ->where('id_pengajuan', $assignment->id_pengajuan)
            ->where('id_auditor', $assignment->id_auditor)
            ->exists();

        if ($hasInspection || $hasReport) {
            throw ValidationException::withMessages([
                'assignment' => 'Auditor tidak dapat diubah atau dihapus karena pemeriksaan sudah dimulai.',
            ]);
        }
    }

    private function notifyAssignmentAuditor(object $auditor, object $pengajuan, string $title, string $message): void
    {
        DB::table('notifikasi')->insert([
            'id_penerima' => $auditor->id_user,
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'kategori' => 'Penugasan Auditor',
            'judul' => $title,
            'isi' => $message,
            'waktu_dibuat' => now(),
            'sudah_dibaca' => 0,
            'status_pengiriman' => 'Terkirim',
            'waktu_dikirim' => now(),
            'email_tujuan' => $auditor->email,
        ]);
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

        // Hitung beban tugas dan kunci perubahan setelah pemeriksaan dimulai.
        $penugasanList = $penugasanList->map(function ($item) use ($id) {
            $item->beban_tugas_aktif = DB::table('penugasan')
                ->where('id_auditor', $item->id_auditor_user)
                ->where('status_penugasan', 'Ditugaskan')
                ->count();
            $item->has_audit_activity = DB::table('pemeriksaan')
                ->where('id_penugasan', $item->id_penugasan)
                ->exists() || DB::table('laporan')
                ->where('id_pengajuan', $id)
                ->where('id_auditor', $item->id_auditor_user)
                ->exists();
            return $item;
        });

        $auditorOptions = DB::table('users')
            ->where('role', 'Auditor')
            ->get(['id_user', 'nama', 'status_aktif', 'status_verifikasi', 'ketersediaan']);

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
            'auditorOptions' => $auditorOptions,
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
