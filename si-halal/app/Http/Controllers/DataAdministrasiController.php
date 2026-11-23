<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DataAdministrasiController extends Controller
{
    /**
     * Helper untuk mengambil jumlah notifikasi belum dibaca untuk badge sidebar.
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
     * Format tanggal singkat (mis. 20 Nov 2026)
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
     * 1. Halaman Daftar Data Administrasi (Frame 12, Frame 12.1, Frame 12.4, Frame 12.5)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        try {
            $search = trim($request->query('search', ''));

            $query = DB::table('data_administrasi')
                ->leftJoin('users', 'data_administrasi.id_user', '=', 'users.id_user')
                ->select('data_administrasi.*', 'users.nama as nama_user');

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('data_administrasi.jenis_data', 'LIKE', '%' . $search . '%')
                      ->orWhere('data_administrasi.informasi_data', 'LIKE', '%' . $search . '%');
                });
            }

            $totalItems = (clone $query)->count();

            // Urutkan berdasarkan ID data admin
            $dataList = $query
                ->orderBy('data_administrasi.id_data_admin', 'asc')
                ->paginate(10)
                ->withQueryString();

            return view('admin.data-administrasi', [
                'viewMode' => 'index',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'dataList' => $dataList,
                'totalItems' => $totalItems,
                'search' => $search,
            ]);
        } catch (\Throwable $e) {
            return view('admin.data-administrasi', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'errorMessage' => $e->getMessage(),
            ]);
        }
    }

    /**
     * 2. Form Tambah Data Administrasi (Frame 12.2)
     */
    public function create()
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        return view('admin.data-administrasi', [
            'viewMode' => 'create',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
        ]);
    }

    /**
     * 3. Simpan Data Administrasi Baru
     */
    public function store(Request $request)
    {
        $rules = [
            'jenis_data' => ['required', 'string', 'max:100'],
            'informasi_data' => ['required', 'string', 'regex:/[^\s]/'],
        ];

        $messages = [
            'jenis_data.required' => 'Nama / jenis data wajib diisi.',
            'jenis_data.max' => 'Nama / jenis data maksimal 100 karakter.',
            'informasi_data.required' => 'Informasi data wajib diisi dan tidak boleh hanya berisi spasi.',
            'informasi_data.regex' => 'Informasi data wajib diisi dan tidak boleh hanya berisi spasi.',
        ];

        $request->validate($rules, $messages);

        try {
            $userId = Auth::id();
            $jenisData = trim($request->input('jenis_data'));
            $informasiData = trim($request->input('informasi_data'));

            DB::table('data_administrasi')->insert([
                'id_user' => $userId,
                'jenis_data' => $jenisData,
                'informasi_data' => $informasiData,
                'tanggal_diperbarui' => now(),
            ]);

            return redirect()->route('admin.administrasi')->with([
                'success_title' => 'Data administrasi berhasil disimpan.',
                'success_subtitle' => $jenisData . ' telah ditambahkan ke daftar.',
            ]);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data administrasi: ' . $e->getMessage());
        }
    }

    /**
     * 4. Form Edit Data Administrasi (Frame 12.3)
     */
    public function edit($id)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        try {
            $dataAdmin = DB::table('data_administrasi')->where('id_data_admin', $id)->first();

            if (!$dataAdmin) {
                return view('admin.data-administrasi', [
                    'viewMode' => 'not_found',
                    'user' => $user,
                    'unreadNotifications' => $unreadNotifications,
                ]);
            }

            return view('admin.data-administrasi', [
                'viewMode' => 'edit',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'dataAdmin' => $dataAdmin,
            ]);
        } catch (\Throwable $e) {
            return view('admin.data-administrasi', [
                'viewMode' => 'error',
                'user' => $user,
                'unreadNotifications' => $unreadNotifications,
                'errorMessage' => $e->getMessage(),
            ]);
        }
    }

    /**
     * 5. Perbarui Data Administrasi
     */
    public function update(Request $request, $id)
    {
        $rules = [
            'jenis_data' => ['required', 'string', 'max:100'],
            'informasi_data' => ['required', 'string', 'regex:/[^\s]/'],
        ];

        $messages = [
            'jenis_data.required' => 'Nama / jenis data wajib diisi.',
            'jenis_data.max' => 'Nama / jenis data maksimal 100 karakter.',
            'informasi_data.required' => 'Informasi data wajib diisi dan tidak boleh hanya berisi spasi.',
            'informasi_data.regex' => 'Informasi data wajib diisi dan tidak boleh hanya berisi spasi.',
        ];

        $request->validate($rules, $messages);

        try {
            $userId = Auth::id();
            $jenisData = trim($request->input('jenis_data'));
            $informasiData = trim($request->input('informasi_data'));

            $updated = DB::table('data_administrasi')
                ->where('id_data_admin', $id)
                ->update([
                    'id_user' => $userId,
                    'jenis_data' => $jenisData,
                    'informasi_data' => $informasiData,
                    'tanggal_diperbarui' => now(),
                ]);

            if (!$updated) {
                return redirect()->route('admin.administrasi')->with('error', 'Data administrasi tidak ditemukan.');
            }

            return redirect()->route('admin.administrasi')->with([
                'success_title' => 'Data administrasi berhasil diperbarui.',
                'success_subtitle' => $jenisData . ' telah diperbarui pada daftar.',
            ]);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data administrasi: ' . $e->getMessage());
        }
    }

    /**
     * 6. Show Data Administrasi (mengarahkan ke edit)
     */
    public function show($id)
    {
        return $this->edit($id);
    }
}
