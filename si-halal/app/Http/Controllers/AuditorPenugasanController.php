<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AuditorPenugasanController extends Controller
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
     * Format tanggal singkat (mis. 21 Nov 2026)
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
     * 1. Halaman Daftar Penugasan Saya (Auditor)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        try {
            $search = trim($request->query('search', ''));
            $statusFilter = trim($request->query('status', ''));
            $tanggalFilter = trim($request->query('tanggal', ''));

            // Query dasar HANYA penugasan milik auditor yang login
            $baseQuery = DB::table('penugasan')
                ->join('pengajuan', 'penugasan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
                ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
                ->where('penugasan.id_auditor', $user->id_user);

            $totalPenugasan = (clone $baseQuery)->count();

            // Query dengan filter pencarian dan status
            $query = DB::table('penugasan')
                ->join('pengajuan', 'penugasan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
                ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
                ->where('penugasan.id_auditor', $user->id_user)
                ->select(
                    'penugasan.id_penugasan',
                    'penugasan.tanggal_penugasan',
                    'penugasan.status_penugasan',
                    'pengajuan.id_pengajuan',
                    'pengajuan.nomor_pengajuan',
                    'pengajuan.status_pengajuan',
                    'pelaku_usaha.nama_usaha',
                    DB::raw("(SELECT nama_produk FROM produk WHERE produk.id_pengajuan = pengajuan.id_pengajuan LIMIT 1) as nama_produk")
                );

            // Filter Pencarian (nomor pengajuan, nama usaha, nama produk)
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('pengajuan.nomor_pengajuan', 'LIKE', '%' . $search . '%')
                      ->orWhere('pelaku_usaha.nama_usaha', 'LIKE', '%' . $search . '%')
                      ->orWhereExists(function ($sub) use ($search) {
                          $sub->select(DB::raw(1))
                              ->from('produk')
                              ->whereColumn('produk.id_pengajuan', 'pengajuan.id_pengajuan')
                              ->where('produk.nama_produk', 'LIKE', '%' . $search . '%');
                      });
                });
            }

            // Filter Status (5 status baku: Menunggu Verifikasi, Ditugaskan, Sedang Diperiksa, Perlu Perbaikan, Selesai)
            if (!empty($statusFilter) && $statusFilter !== 'Semua status') {
                $query->where('pengajuan.status_pengajuan', $statusFilter);
            }

            // Filter Tanggal Penugasan
            if (!empty($tanggalFilter) && $tanggalFilter !== 'Semua tanggal') {
                if ($tanggalFilter === 'hari_ini' || $tanggalFilter === 'Hari ini') {
                    $query->whereDate('penugasan.tanggal_penugasan', Carbon::today());
                } elseif ($tanggalFilter === '7_hari' || $tanggalFilter === '7 hari terakhir') {
                    $query->where('penugasan.tanggal_penugasan', '>=', Carbon::now()->subDays(7));
                } elseif ($tanggalFilter === '30_hari' || $tanggalFilter === '30 hari terakhir') {
                    $query->where('penugasan.tanggal_penugasan', '>=', Carbon::now()->subDays(30));
                }
            }

            $filteredCount = (clone $query)->count();

            $penugasanList = $query
                ->orderBy('penugasan.tanggal_penugasan', 'desc')
                ->orderBy('penugasan.id_penugasan', 'desc')
                ->paginate(8)
                ->withQueryString();

            return view('auditor.penugasan', [
                'viewMode' => 'index',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'penugasanList' => $penugasanList,
                'totalPenugasan' => $totalPenugasan,
                'filteredCount' => $filteredCount,
                'search' => $search,
                'statusFilter' => $statusFilter,
                'tanggalFilter' => $tanggalFilter,
            ]);
        } catch (\Throwable $e) {
            return view('auditor.penugasan', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'errorMessage' => $e->getMessage(),
            ]);
        }
    }

    /**
     * 2. Halaman Detail Pengajuan Auditor
     */
    public function show($id)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        try {
            // Ambil penugasan HANYA jika id_auditor cocok dengan user yang sedang login
            $penugasan = DB::table('penugasan')
                ->join('pengajuan', 'penugasan.id_pengajuan', '=', 'pengajuan.id_pengajuan')
                ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
                ->where('penugasan.id_auditor', $user->id_user)
                ->where('penugasan.id_penugasan', $id)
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

            // Jika bukan milik auditor yang login atau tidak ada, tampilkan "tidak ditemukan"
            if (!$penugasan) {
                return view('auditor.penugasan', [
                    'viewMode' => 'not_found',
                    'user' => $user,
                    'unreadNotifications' => $unreadNotifications,
                ]);
            }

            // Ambil data produk
            $produkList = DB::table('produk')
                ->where('id_pengajuan', $penugasan->id_pengajuan)
                ->get();

            $firstProduk = $produkList->first();

            // Ambil data bahan yang terkait dengan produk pengajuan ini
            $bahanList = DB::table('bahan')
                ->join('produk', 'bahan.id_produk', '=', 'produk.id_produk')
                ->where('produk.id_pengajuan', $penugasan->id_pengajuan)
                ->select('bahan.*', 'produk.nama_produk')
                ->get();

            // Ambil dokumen pengajuan (hanya lihat)
            $dokumenList = DB::table('dokumen')
                ->where('id_pengajuan', $penugasan->id_pengajuan)
                ->get();

            // Cek kelengkapan data & dokumen pengajuan
            // Dokumen dianggap tidak lengkap jika ada yang berstatus 'Tidak Lengkap', 'Belum Tersedia', atau 'Perlu Diperbarui'
            $incompleteDocsCount = $dokumenList->filter(function ($doc) {
                return in_array($doc->status_dokumen, ['Tidak Lengkap', 'Belum Tersedia', 'Perlu Diperbarui']);
            })->count();

            $isDataComplete = ($dokumenList->isNotEmpty() && $incompleteDocsCount === 0);

            return view('auditor.penugasan', [
                'viewMode' => 'detail',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'penugasan' => $penugasan,
                'produkList' => $produkList,
                'firstProduk' => $firstProduk,
                'bahanList' => $bahanList,
                'dokumenList' => $dokumenList,
                'isDataComplete' => $isDataComplete,
                'incompleteDocsCount' => $incompleteDocsCount,
            ]);
        } catch (\Throwable $e) {
            return view('auditor.penugasan', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'errorMessage' => $e->getMessage(),
            ]);
        }
    }

    public function serveDocument($idDokumen)
    {
        $user = Auth::user();
        $dokumen = DB::table('dokumen')
            ->join('penugasan', 'dokumen.id_pengajuan', '=', 'penugasan.id_pengajuan')
            ->where('penugasan.id_auditor', $user->id_user)
            ->where('dokumen.id_dokumen', $idDokumen)
            ->select('dokumen.*')
            ->first();

        if (!$dokumen || empty($dokumen->path_file)) {
            abort(404, 'Berkas dokumen tidak ditemukan.');
        }

        $relativePath = ltrim(str_replace('\\', '/', $dokumen->path_file), '/');
        $storagePrefix = 'dokumen/' . $dokumen->id_pengajuan . '/';

        if (Str::startsWith($relativePath, $storagePrefix)) {
            if (!Storage::disk('public')->exists($relativePath)) {
                abort(404, 'Berkas dokumen tidak ditemukan.');
            }

            $absolutePath = Storage::disk('public')->path($relativePath);
        } elseif (Str::startsWith($relativePath, 'uploads/')) {
            $uploadsRoot = realpath(public_path('uploads'));
            $absolutePath = realpath(public_path($relativePath));

            if (
                $absolutePath === false
                || $uploadsRoot === false
                || !Str::startsWith($absolutePath, $uploadsRoot . DIRECTORY_SEPARATOR)
            ) {
                abort(404, 'Berkas dokumen tidak ditemukan.');
            }
        } else {
            abort(404, 'Berkas dokumen tidak ditemukan.');
        }

        $mimeType = mime_content_type($absolutePath) ?: 'application/octet-stream';
        $fileName = str_replace(["\r", "\n", '"'], '', basename($dokumen->nama_file ?: $relativePath));

        return response()->file($absolutePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }
}
