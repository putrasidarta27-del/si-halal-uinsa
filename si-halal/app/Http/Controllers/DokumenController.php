<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DokumenController extends Controller
{
    /**
     * Daftar 6 nama dokumen persyaratan standar sesuai skema database.
     */
    protected array $standardDocuments = [
        'Nomor Induk Berusaha (NIB)',
        'Identitas Penanggung Jawab (KTP)',
        'Penetapan Penyelia Halal',
        'Manual Sistem Jaminan Produk Halal',
        'Daftar Produk',
        'Daftar Bahan',
    ];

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
     * Buat daftar awal persyaratan hanya saat pengajuan belum memiliki dokumen.
     */
    protected function ensureInitialDocumentsExist($idPengajuan): void
    {
        $hasDocuments = DB::table('dokumen')
            ->where('id_pengajuan', $idPengajuan)
            ->exists();

        if ($hasDocuments) {
            return;
        }

        foreach ($this->standardDocuments as $docName) {
            DB::table('dokumen')->insert([
                'id_pengajuan' => $idPengajuan,
                'id_user' => null,
                'nama_dokumen' => $docName,
                'jenis_dokumen' => 'Persyaratan',
                'nama_file' => null,
                'path_file' => null,
                'ukuran_file' => null,
                'tanggal_unggah' => null,
                'status_dokumen' => 'Belum Tersedia',
            ]);
        }
    }

    /**
     * 1. Daftar Pengajuan Dokumen:
     * Menampilkan pengajuan beserta ringkasan jumlah dokumen dan status kelengkapan.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        $search = trim($request->query('search', ''));
        $statusFilter = trim($request->query('status_kelengkapan', ''));

        // Query pengajuan bergabung dengan pelaku usaha dan agregasi tabel dokumen
        $query = DB::table('pengajuan')
            ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
            ->select(
                'pengajuan.id_pengajuan',
                'pengajuan.nomor_pengajuan',
                'pengajuan.tanggal_pengajuan',
                'pengajuan.status_pengajuan',
                'pengajuan.sumber_data',
                'pelaku_usaha.nama_usaha'
            );

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('pengajuan.nomor_pengajuan', 'LIKE', '%' . $search . '%')
                  ->orWhere('pelaku_usaha.nama_usaha', 'LIKE', '%' . $search . '%');
            });
        }

        $allPengajuan = $query
            ->orderBy('pengajuan.tanggal_pengajuan', 'desc')
            ->orderBy('pengajuan.id_pengajuan', 'desc')
            ->get();

        // Hitung agregasi dokumen untuk tiap pengajuan
        $pengajuanIds = $allPengajuan->pluck('id_pengajuan')->toArray();
        $dokumenCounts = DB::table('dokumen')
            ->whereIn('id_pengajuan', $pengajuanIds)
            ->select(
                'id_pengajuan',
                DB::raw('COUNT(*) as total_dokumen'),
                DB::raw("SUM(CASE WHEN status_dokumen = 'Tersedia' THEN 1 ELSE 0 END) as count_tersedia"),
                DB::raw("SUM(CASE WHEN status_dokumen = 'Perlu Diperbarui' THEN 1 ELSE 0 END) as count_perlu_diperbarui"),
                DB::raw("SUM(CASE WHEN status_dokumen = 'Tidak Lengkap' THEN 1 ELSE 0 END) as count_tidak_lengkap"),
                DB::raw("SUM(CASE WHEN status_dokumen = 'Belum Tersedia' THEN 1 ELSE 0 END) as count_belum_tersedia")
            )
            ->groupBy('id_pengajuan')
            ->get()
            ->keyBy('id_pengajuan');

        // Petakan status kelengkapan ke tiap objek pengajuan
        $items = $allPengajuan->map(function ($p) use ($dokumenCounts) {
            $counts = $dokumenCounts->get($p->id_pengajuan);
            $total = $counts ? (int)$counts->total_dokumen : 0;
            $tersedia = $counts ? (int)$counts->count_tersedia : 0;
            $perluRevisi = $counts ? (int)$counts->count_perlu_diperbarui : 0;
            $tidakLengkap = $counts ? (int)$counts->count_tidak_lengkap : 0;
            $belumTersedia = $counts ? (int)$counts->count_belum_tersedia : 0;

            // Jika belum ada row dokumen sama sekali, anggap 6 belum tersedia
            if ($total === 0) {
                $total = 6;
                $belumTersedia = 6;
            }

            // Tentukan status kelengkapan keseluruhan
            if ($tersedia === $total && $total > 0) {
                $statusKelengkapan = 'Lengkap';
            } elseif ($perluRevisi > 0) {
                $statusKelengkapan = 'Perlu Diperbarui';
            } elseif ($tidakLengkap > 0) {
                $statusKelengkapan = 'Tidak Lengkap';
            } else {
                $statusKelengkapan = 'Belum Lengkap';
            }

            $p->total_dokumen = $total;
            $p->dokumen_tersedia = $tersedia;
            $p->status_kelengkapan = $statusKelengkapan;

            return $p;
        });

        // Terapkan filter status kelengkapan jika dipilih
        if (!empty($statusFilter) && $statusFilter !== 'Semua Kelengkapan') {
            $items = $items->filter(function ($item) use ($statusFilter) {
                return $item->status_kelengkapan === $statusFilter;
            });
        }

        // Hitung statistik untuk header card
        $statTotal = $allPengajuan->count();
        $statLengkap = $items->where('status_kelengkapan', 'Lengkap')->count();
        $statBelumLengkap = $items->where('status_kelengkapan', 'Belum Lengkap')->count();
        $statPerluDiperbarui = $items->where('status_kelengkapan', 'Perlu Diperbarui')->count();

        // Paginasi manual untuk collection
        $page = (int)$request->input('page', 1);
        $perPage = 10;
        $totalItems = $items->count();
        $paginatedItems = new \Illuminate\Pagination\LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $totalItems,
            $perPage,
            $page,
            ['path' => route('admin.dokumen'), 'query' => $request->query()]
        );

        return view('admin.dokumen', [
            'viewMode' => 'index',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'pengajuanList' => $paginatedItems,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'statTotal' => $statTotal,
            'statLengkap' => $statLengkap,
            'statBelumLengkap' => $statBelumLengkap,
            'statPerluDiperbarui' => $statPerluDiperbarui,
        ]);
    }

    /**
     * 2. Detail Dokumen per Pengajuan:
     * Menampilkan daftar 6 dokumen persyaratan beserta status ketersediaan dan tombol aksi.
     */
    public function show(Request $request, $idPengajuan)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        $pengajuan = DB::table('pengajuan')->where('id_pengajuan', $idPengajuan)->first();
        if (!$pengajuan) {
            return redirect()->route('admin.dokumen')->with('error', 'Data pengajuan tidak ditemukan.');
        }

        $pelaku = DB::table('pelaku_usaha')->where('id_pelaku_usaha', $pengajuan->id_pelaku_usaha)->first();

        // Buat daftar awal, tetapi jangan memulihkan dokumen yang sengaja dihapus/diubah namanya.
        $this->ensureInitialDocumentsExist($idPengajuan);

        $dokumenList = DB::table('dokumen')
            ->where('id_pengajuan', $idPengajuan)
            ->orderBy('id_dokumen', 'asc')
            ->get();

        $countTersedia = $dokumenList->where('status_dokumen', 'Tersedia')->count();
        $countTotal = $dokumenList->count();
        $isLengkap = ($countTersedia === $countTotal && $countTotal > 0);

        return view('admin.dokumen', [
            'viewMode' => 'show',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'pengajuan' => $pengajuan,
            'pelaku' => $pelaku,
            'dokumenList' => $dokumenList,
            'countTersedia' => $countTersedia,
            'countTotal' => $countTotal,
            'isLengkap' => $isLengkap,
        ]);
    }

    public function addRequirement(Request $request, $idPengajuan)
    {
        if (!DB::table('pengajuan')->where('id_pengajuan', $idPengajuan)->exists()) {
            return redirect()->route('admin.dokumen')->with('error', 'Data pengajuan tidak ditemukan.');
        }

        $request->merge(['nama_dokumen' => trim((string) $request->input('nama_dokumen'))]);
        $validated = $request->validate([
            'nama_dokumen' => [
                'required',
                'string',
                'max:150',
                Rule::unique('dokumen', 'nama_dokumen')->where('id_pengajuan', $idPengajuan),
            ],
        ], [
            'nama_dokumen.required' => 'Nama dokumen wajib diisi.',
            'nama_dokumen.max' => 'Nama dokumen maksimal 150 karakter.',
            'nama_dokumen.unique' => 'Nama dokumen tersebut sudah ada pada pengajuan ini.',
        ]);

        DB::table('dokumen')->insert([
            'id_pengajuan' => $idPengajuan,
            'id_user' => Auth::id(),
            'nama_dokumen' => $validated['nama_dokumen'],
            'jenis_dokumen' => 'Persyaratan',
            'nama_file' => null,
            'path_file' => null,
            'ukuran_file' => null,
            'tanggal_unggah' => null,
            'status_dokumen' => 'Belum Tersedia',
        ]);

        return redirect()->route('admin.dokumen.show', $idPengajuan)
            ->with('success', 'Nama dokumen berhasil ditambahkan.');
    }

    public function renameRequirement(Request $request, $idPengajuan, $idDokumen)
    {
        $dokumen = DB::table('dokumen')
            ->where('id_dokumen', $idDokumen)
            ->where('id_pengajuan', $idPengajuan)
            ->first();

        if (!$dokumen) {
            return redirect()->route('admin.dokumen.show', $idPengajuan)
                ->with('error', 'Dokumen tidak ditemukan pada pengajuan ini.');
        }

        $request->merge(['nama_dokumen' => trim((string) $request->input('nama_dokumen'))]);
        $validated = $request->validate([
            'nama_dokumen' => [
                'required',
                'string',
                'max:150',
                Rule::unique('dokumen', 'nama_dokumen')
                    ->where('id_pengajuan', $idPengajuan)
                    ->ignore($idDokumen, 'id_dokumen'),
            ],
        ], [
            'nama_dokumen.required' => 'Nama dokumen wajib diisi.',
            'nama_dokumen.max' => 'Nama dokumen maksimal 150 karakter.',
            'nama_dokumen.unique' => 'Nama dokumen tersebut sudah ada pada pengajuan ini.',
        ]);

        DB::table('dokumen')
            ->where('id_dokumen', $idDokumen)
            ->where('id_pengajuan', $idPengajuan)
            ->update(['nama_dokumen' => $validated['nama_dokumen']]);

        return redirect()->route('admin.dokumen.show', $idPengajuan)
            ->with('success', 'Nama dokumen berhasil diperbarui.');
    }

    public function deleteRequirement($idPengajuan, $idDokumen)
    {
        $dokumen = DB::table('dokumen')
            ->where('id_dokumen', $idDokumen)
            ->where('id_pengajuan', $idPengajuan)
            ->first();

        if (!$dokumen) {
            return redirect()->route('admin.dokumen.show', $idPengajuan)
                ->with('error', 'Dokumen tidak ditemukan pada pengajuan ini.');
        }

        if (DB::table('dokumen_revisi')->where('id_dokumen_awal', $idDokumen)->exists()) {
            return redirect()->route('admin.dokumen.show', $idPengajuan)
                ->with('error', 'Dokumen tidak dapat dihapus karena memiliki riwayat revisi.');
        }

        $documentCount = DB::table('dokumen')->where('id_pengajuan', $idPengajuan)->count();
        if ($documentCount <= 1) {
            return redirect()->route('admin.dokumen.show', $idPengajuan)
                ->with('error', 'Minimal satu jenis dokumen harus tersedia pada pengajuan.');
        }

        DB::table('dokumen')
            ->where('id_dokumen', $idDokumen)
            ->where('id_pengajuan', $idPengajuan)
            ->delete();

        $fileDeleted = $this->deleteStoredDocumentFile($idPengajuan, $dokumen->path_file);
        $redirect = redirect()->route('admin.dokumen.show', $idPengajuan);

        if (!$fileDeleted) {
            return $redirect->with('warning', 'Nama dokumen berhasil dihapus, tetapi berkas fisiknya gagal dihapus.');
        }

        return $redirect->with('success', 'Dokumen berhasil dihapus.');
    }

    private function deleteStoredDocumentFile($idPengajuan, ?string $path): bool
    {
        if (empty($path)) {
            return true;
        }

        $relativePath = ltrim($path, '/');
        $storagePrefix = 'dokumen/' . $idPengajuan . '/';
        if (Str::startsWith($relativePath, $storagePrefix)) {
            if (!Storage::disk('public')->exists($relativePath)) {
                return true;
            }

            return Storage::disk('public')->delete($relativePath);
        }

        if (!Str::startsWith($relativePath, 'uploads/')) {
            return true;
        }

        $uploadsRoot = realpath(public_path('uploads'));
        $resolvedPath = realpath(public_path($relativePath));
        if ($resolvedPath === false) {
            return true;
        }

        if ($uploadsRoot === false || !Str::startsWith($resolvedPath, $uploadsRoot . DIRECTORY_SEPARATOR)) {
            return false;
        }

        return unlink($resolvedPath);
    }

    /**
     * 3. Form Unggah Dokumen (Frame 298-106901).
     */
    public function uploadForm($idPengajuan, $idDokumen)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        $pengajuan = DB::table('pengajuan')->where('id_pengajuan', $idPengajuan)->first();
        $dokumen = DB::table('dokumen')->where('id_dokumen', $idDokumen)->first();

        if (!$pengajuan || !$dokumen) {
            return redirect()->route('admin.dokumen')->with('error', 'Data pengajuan atau dokumen tidak ditemukan.');
        }

        $pelaku = DB::table('pelaku_usaha')->where('id_pelaku_usaha', $pengajuan->id_pelaku_usaha)->first();

        return view('admin.dokumen', [
            'viewMode' => 'upload',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'pengajuan' => $pengajuan,
            'pelaku' => $pelaku,
            'dokumen' => $dokumen,
            'isUpdate' => false,
        ]);
    }

    /**
     * Simpan Unggahan Dokumen (Validasi format, ukuran, simpan ke storage public).
     */
    public function upload(Request $request, $idDokumen)
    {
        $dokumen = DB::table('dokumen')->where('id_dokumen', $idDokumen)->first();
        if (!$dokumen) {
            return redirect()->route('admin.dokumen')->with('error', 'Dokumen tidak ditemukan.');
        }

        // Validasi format dan ukuran file: PDF, JPG, JPEG, PNG, max 5 MB (5120 KB)
        $request->validate([
            'file_dokumen' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
            'status_dokumen' => [
                'nullable',
                Rule::in(['Tersedia', 'Perlu Diperbarui', 'Tidak Lengkap', 'Belum Tersedia']),
            ],
        ], [
            'file_dokumen.required' => 'File dokumen wajib dipilih.',
            'file_dokumen.mimes' => 'Format file tidak sesuai. Format yang diperbolehkan hanya PDF, JPG, JPEG, atau PNG.',
            'file_dokumen.max' => 'Ukuran file melebihi batas maksimal 5 MB.',
        ]);

        $file = $request->file('file_dokumen');
        $originalName = $file->getClientOriginalName();
        $fileSizeKb = round($file->getSize() / 1024);
        $extension = $file->getClientOriginalExtension();

        // Simpan file di storage/app/public/dokumen/{id_pengajuan}/ (disk public)
        $folder = 'dokumen/' . $dokumen->id_pengajuan;
        $fileName = 'dok_' . $dokumen->id_dokumen . '_' . time() . '.' . $extension;
        $storedPath = $file->storeAs($folder, $fileName, 'public');

        // Status default saat diunggah adalah 'Tersedia'
        $statusDokumen = $request->input('status_dokumen', 'Tersedia');

        DB::table('dokumen')->where('id_dokumen', $idDokumen)->update([
            'id_user' => Auth::id(),
            'nama_file' => $originalName,
            'path_file' => $storedPath,
            'ukuran_file' => $fileSizeKb,
            'tanggal_unggah' => now(),
            'status_dokumen' => $statusDokumen,
        ]);

        return redirect()->route('admin.dokumen.success', $idDokumen)
            ->with('action_status', 'uploaded');
    }

    /**
     * 4. Form Perbarui Dokumen (Frame 298-107163).
     */
    public function updateForm($idPengajuan, $idDokumen)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        $pengajuan = DB::table('pengajuan')->where('id_pengajuan', $idPengajuan)->first();
        $dokumen = DB::table('dokumen')->where('id_dokumen', $idDokumen)->first();

        if (!$pengajuan || !$dokumen) {
            return redirect()->route('admin.dokumen')->with('error', 'Data pengajuan atau dokumen tidak ditemukan.');
        }

        $pelaku = DB::table('pelaku_usaha')->where('id_pelaku_usaha', $pengajuan->id_pelaku_usaha)->first();

        return view('admin.dokumen', [
            'viewMode' => 'edit',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'pengajuan' => $pengajuan,
            'pelaku' => $pelaku,
            'dokumen' => $dokumen,
            'isUpdate' => true,
        ]);
    }

    /**
     * Proses Perbarui Dokumen.
     */
    public function update(Request $request, $idDokumen)
    {
        $dokumen = DB::table('dokumen')->where('id_dokumen', $idDokumen)->first();
        if (!$dokumen) {
            return redirect()->route('admin.dokumen')->with('error', 'Dokumen tidak ditemukan.');
        }

        // Validasi format dan ukuran file
        $request->validate([
            'file_dokumen' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
            'status_dokumen' => [
                'required',
                Rule::in(['Tersedia', 'Perlu Diperbarui', 'Tidak Lengkap', 'Belum Tersedia']),
            ],
        ], [
            'file_dokumen.required' => 'File dokumen pembaruan wajib dipilih.',
            'file_dokumen.mimes' => 'Format file tidak sesuai. Format yang diperbolehkan hanya PDF, JPG, JPEG, atau PNG.',
            'file_dokumen.max' => 'Ukuran file melebihi batas maksimal 5 MB.',
            'status_dokumen.required' => 'Status dokumen wajib dipilih.',
        ]);

        $file = $request->file('file_dokumen');
        $originalName = $file->getClientOriginalName();
        $fileSizeKb = round($file->getSize() / 1024);
        $extension = $file->getClientOriginalExtension();

        // Hapus file lama dari disk public jika ada
        if (!empty($dokumen->path_file) && Storage::disk('public')->exists($dokumen->path_file)) {
            Storage::disk('public')->delete($dokumen->path_file);
        }

        // Simpan file baru di storage/app/public/dokumen/{id_pengajuan}/
        $folder = 'dokumen/' . $dokumen->id_pengajuan;
        $fileName = 'dok_' . $dokumen->id_dokumen . '_' . time() . '.' . $extension;
        $storedPath = $file->storeAs($folder, $fileName, 'public');

        DB::table('dokumen')->where('id_dokumen', $idDokumen)->update([
            'id_user' => Auth::id(),
            'nama_file' => $originalName,
            'path_file' => $storedPath,
            'ukuran_file' => $fileSizeKb,
            'tanggal_unggah' => now(),
            'status_dokumen' => $request->input('status_dokumen', 'Tersedia'),
        ]);

        return redirect()->route('admin.dokumen.success', $idDokumen)
            ->with('action_status', 'updated');
    }

    /**
     * 5. Konfirmasi Berhasil Disimpan (Frame 298-107299).
     */
    public function success($idDokumen)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        $dokumen = DB::table('dokumen')->where('id_dokumen', $idDokumen)->first();
        if (!$dokumen) {
            return redirect()->route('admin.dokumen')->with('error', 'Dokumen tidak ditemukan.');
        }

        $pengajuan = DB::table('pengajuan')->where('id_pengajuan', $dokumen->id_pengajuan)->first();
        $pelaku = DB::table('pelaku_usaha')->where('id_pelaku_usaha', $pengajuan->id_pelaku_usaha)->first();

        return view('admin.dokumen', [
            'viewMode' => 'success',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'dokumen' => $dokumen,
            'pengajuan' => $pengajuan,
            'pelaku' => $pelaku,
        ]);
    }

    /**
     * 6. Pratinjau Dokumen (Frame 298-107652).
     */
    public function preview($idDokumen)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        $dokumen = DB::table('dokumen')->where('id_dokumen', $idDokumen)->first();
        if (!$dokumen) {
            return redirect()->route('admin.dokumen')->with('error', 'Dokumen tidak ditemukan.');
        }

        $pengajuan = DB::table('pengajuan')->where('id_pengajuan', $dokumen->id_pengajuan)->first();
        $pelaku = DB::table('pelaku_usaha')->where('id_pelaku_usaha', $pengajuan->id_pelaku_usaha)->first();

        // Cek apakah dokumen belum tersedia
        $isAvailable = !empty($dokumen->nama_file) && $dokumen->status_dokumen !== 'Belum Tersedia';

        // Tentukan ekstensi
        $extension = strtolower(pathinfo($dokumen->nama_file ?? '', PATHINFO_EXTENSION));
        $isPdf = ($extension === 'pdf');
        $isImage = in_array($extension, ['jpg', 'jpeg', 'png']);

        return view('admin.dokumen', [
            'viewMode' => 'preview',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'dokumen' => $dokumen,
            'pengajuan' => $pengajuan,
            'pelaku' => $pelaku,
            'isAvailable' => $isAvailable,
            'isPdf' => $isPdf,
            'isImage' => $isImage,
        ]);
    }

    /**
     * Stream file untuk pratinjau (inline) tanpa memerlukan artisan storage:link.
     */
    public function serveFile($idDokumen)
    {
        $dokumen = DB::table('dokumen')->where('id_dokumen', $idDokumen)->first();
        if (!$dokumen || empty($dokumen->path_file)) {
            abort(404, 'Dokumen belum tersedia.');
        }

        // Cek di storage disk public (storage/app/public)
        if (Storage::disk('public')->exists($dokumen->path_file)) {
            $path = Storage::disk('public')->path($dokumen->path_file);
            $mime = mime_content_type($path) ?: 'application/octet-stream';
            return response()->file($path, [
                'Content-Type' => $mime,
                'Content-Disposition' => 'inline; filename="' . $dokumen->nama_file . '"',
            ]);
        }

        // Cek jika path_file mengarah ke folder public langsung
        $cleanPath = ltrim($dokumen->path_file, '/');
        if (file_exists(public_path($cleanPath))) {
            return response()->file(public_path($cleanPath), [
                'Content-Disposition' => 'inline; filename="' . $dokumen->nama_file . '"',
            ]);
        }

        // Fallback untuk data simulasi SQL (mis. /uploads/01277/nib_01277.pdf) yang file fisiknya dummy
        return view('admin.dokumen-mockup-file', [
            'dokumen' => $dokumen,
        ]);
    }

    /**
     * Unduh file dokumen secara aman.
     */
    public function downloadFile($idDokumen)
    {
        $dokumen = DB::table('dokumen')->where('id_dokumen', $idDokumen)->first();
        if (!$dokumen || empty($dokumen->path_file)) {
            return back()->with('error', 'Dokumen belum tersedia untuk diunduh.');
        }

        if (Storage::disk('public')->exists($dokumen->path_file)) {
            return Storage::disk('public')->download($dokumen->path_file, $dokumen->nama_file);
        }

        $cleanPath = ltrim($dokumen->path_file, '/');
        if (file_exists(public_path($cleanPath))) {
            return response()->download(public_path($cleanPath), $dokumen->nama_file);
        }

        return back()->with('error', 'File fisik dokumen belum tersedia di penyimpanan lokal (data simulasi).');
    }
}
