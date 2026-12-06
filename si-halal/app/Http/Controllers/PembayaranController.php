<?php

namespace App\Http\Controllers;

use App\Support\TarifPembayaranCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PembayaranController extends Controller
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
     * Pastikan data baris pembayaran ada untuk suatu pengajuan.
     */
    protected function ensurePembayaranExists($idPengajuan)
    {
        $exists = DB::table('pembayaran')->where('id_pengajuan', $idPengajuan)->exists();
        if (!$exists) {
            $pelaku = DB::table('pengajuan')
                ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
                ->where('pengajuan.id_pengajuan', $idPengajuan)
                ->select('pelaku_usaha.skala_usaha', 'pelaku_usaha.jenis_usaha')
                ->first();
            $tarif = $pelaku ? $this->getConfiguredTariff($pelaku) : null;

            DB::table('pembayaran')->insert([
                'id_pengajuan' => $idPengajuan,
                'id_user' => null,
                'informasi_pembayaran' => 'Bukti belum diterima',
                'nominal_tagihan' => $tarif ? $tarif->nominal_dasar : 0,
                'jarak_km' => 0,
                'biaya_per_km' => $tarif ? $tarif->biaya_per_km : null,
                'biaya_ditetapkan_manual' => $tarif ? 0 : 1,
                'nominal_pembayaran' => null,
                'metode_pembayaran' => 'Transfer bank manual',
                'nama_pengirim' => null,
                'tanggal_pembayaran' => null,
                'nama_file_bukti' => null,
                'path_file_bukti' => null,
                'ukuran_file_bukti' => null,
                'cek_nominal_sesuai' => 0,
                'cek_identitas_sesuai' => 0,
                'cek_bukti_terbaca' => 0,
                'status_pembayaran' => 'Belum Terverifikasi',
                'catatan_verifikasi' => null,
                'tanggal_verifikasi' => null,
            ]);
        }
    }

    protected function getConfiguredTariff($pelaku)
    {
        if (empty($pelaku->skala_usaha) || !in_array($pelaku->skala_usaha, config('pilihan.skala_usaha', []), true)) {
            return null;
        }

        return DB::table('tarif_pembayaran')
            ->where('skala_usaha', $pelaku->skala_usaha)
            ->first();
    }

    /**
     * 1. Daftar Verifikasi Pembayaran (Frame 06)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        $search = trim($request->query('search', ''));
        $statusFilter = trim($request->query('status_pembayaran', ''));

        // Pastikan semua pengajuan memiliki data pembayaran
        $allPengajuanIds = DB::table('pengajuan')->pluck('id_pengajuan');
        foreach ($allPengajuanIds as $pId) {
            $this->ensurePembayaranExists($pId);
        }

        // Query daftar pembayaran bergabung dengan pengajuan dan pelaku usaha
        $query = DB::table('pembayaran')
            ->join('pengajuan', 'pembayaran.id_pengajuan', '=', 'pengajuan.id_pengajuan')
            ->join('pelaku_usaha', 'pengajuan.id_pelaku_usaha', '=', 'pelaku_usaha.id_pelaku_usaha')
            ->select(
                'pembayaran.*',
                'pengajuan.nomor_pengajuan',
                'pengajuan.tanggal_pengajuan',
                'pengajuan.status_pengajuan',
                'pelaku_usaha.nama_usaha'
            );

        // Pencarian berdasarkan nomor pengajuan atau nama pelaku usaha
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('pengajuan.nomor_pengajuan', 'LIKE', '%' . $search . '%')
                  ->orWhere('pelaku_usaha.nama_usaha', 'LIKE', '%' . $search . '%');
            });
        }

        // Filter status pembayaran
        if (!empty($statusFilter) && $statusFilter !== 'Semua status pembayaran') {
            $query->where('pembayaran.status_pembayaran', $statusFilter);
        }

        // Hitung statistik Terverifikasi dan Belum Terverifikasi
        $statTerverifikasi = DB::table('pembayaran')->where('status_pembayaran', 'Terverifikasi')->count();
        $statBelumTerverifikasi = DB::table('pembayaran')->where('status_pembayaran', 'Belum Terverifikasi')->count();
        $totalPembayaran = DB::table('pembayaran')->count();

        // Urutkan pengajuan terbaru
        $pembayaranList = $query
            ->orderBy('pengajuan.tanggal_pengajuan', 'desc')
            ->orderBy('pengajuan.id_pengajuan', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pembayaran', [
            'viewMode' => 'index',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'pembayaranList' => $pembayaranList,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'statTerverifikasi' => $statTerverifikasi,
            'statBelumTerverifikasi' => $statBelumTerverifikasi,
            'totalPembayaran' => $totalPembayaran,
        ]);
    }

    /**
     * 2. Detail Pembayaran (Frame 06.1 - 06.5)
     */
    public function show($id)
    {
        $user = Auth::user();
        $unreadNotifications = $this->getUnreadNotifications($user->id_user);

        // Cari pembayaran berdasarkan id_pembayaran atau id_pengajuan
        $pembayaran = DB::table('pembayaran')
            ->where('id_pembayaran', $id)
            ->orWhere('id_pengajuan', $id)
            ->first();

        if (!$pembayaran) {
            return redirect()->route('admin.pembayaran')->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $pengajuan = DB::table('pengajuan')->where('id_pengajuan', $pembayaran->id_pengajuan)->first();
        if (!$pengajuan) {
            return redirect()->route('admin.pembayaran')->with('error', 'Data pengajuan tidak ditemukan.');
        }

        $pelaku = DB::table('pelaku_usaha')->where('id_pelaku_usaha', $pengajuan->id_pelaku_usaha)->first();
        $produk = DB::table('produk')->where('id_pengajuan', $pengajuan->id_pengajuan)->first();
        $tarifPembayaran = $this->getConfiguredTariff($pelaku);
        $jarakKm = (float) ($pembayaran->jarak_km ?? 0);
        $biayaPerKm = (float) (
            $tarifPembayaran->biaya_per_km
            ?? $pembayaran->biaya_per_km
            ?? TarifPembayaranCalculator::DEFAULT_BIAYA_PER_KM
        );
        $nominalDasar = (float) ($tarifPembayaran->nominal_dasar ?? 0);
        $nominalOtomatis = $tarifPembayaran
            ? TarifPembayaranCalculator::calculate($nominalDasar, $jarakKm, $biayaPerKm)
            : null;
        $nominalTagihanTampilan = empty($pembayaran->biaya_ditetapkan_manual) && $nominalOtomatis !== null
            ? $nominalOtomatis
            : $pembayaran->nominal_tagihan;

        // Cari data petugas verifikasi jika ada
        $petugasVerifikasi = null;
        if (!empty($pembayaran->id_user)) {
            $petugasVerifikasi = DB::table('users')->where('id_user', $pembayaran->id_user)->first();
        }

        return view('admin.pembayaran', [
            'viewMode' => 'detail',
            'user' => $user,
            'unreadNotifications' => $unreadNotifications,
            'pembayaran' => $pembayaran,
            'pengajuan' => $pengajuan,
            'pelaku' => $pelaku,
            'produk' => $produk,
            'tarifPembayaran' => $tarifPembayaran,
            'biayaPerKm' => $biayaPerKm,
            'nominalDasar' => $nominalDasar,
            'nominalOtomatis' => $nominalOtomatis,
            'nominalTagihanTampilan' => $nominalTagihanTampilan,
            'petugasVerifikasi' => $petugasVerifikasi,
        ]);
    }

    /**
     * Simpan informasi pembayaran yang dicatat secara manual oleh admin.
     */
    public function updateDetails(Request $request, $id)
    {
        $validated = $request->validate([
            'nominal_tagihan' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'jarak_km' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'gunakan_tarif_otomatis' => ['nullable', 'boolean'],
            'catatan_perubahan_tagihan' => ['nullable', 'string', 'max:1000'],
            'nominal_pembayaran' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'metode_pembayaran' => ['required', 'string', 'max:50'],
            'nama_pengirim' => ['nullable', 'string', 'max:100'],
            'tanggal_pembayaran' => ['nullable', 'date'],
            'bukti_transfer' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'nominal_tagihan.required' => 'Nominal tagihan wajib diisi.',
            'nominal_tagihan.numeric' => 'Nominal tagihan harus berupa angka.',
            'nominal_tagihan.max' => 'Nominal tagihan melebihi batas maksimum.',
            'jarak_km.required' => 'Jarak lokasi produksi wajib diisi; gunakan 0 jika tidak ada biaya jarak.',
            'jarak_km.numeric' => 'Jarak lokasi produksi harus berupa angka dalam kilometer.',
            'jarak_km.min' => 'Jarak lokasi produksi tidak boleh negatif.',
            'nominal_pembayaran.numeric' => 'Nominal pembayaran harus berupa angka.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib diisi.',
            'tanggal_pembayaran.date' => 'Tanggal pembayaran tidak valid.',
            'bukti_transfer.mimes' => 'Bukti transfer harus berupa JPG, PNG, atau PDF.',
            'bukti_transfer.max' => 'Ukuran bukti transfer maksimal 5 MB.',
        ]);

        $target = DB::table('pembayaran')
            ->where('id_pembayaran', $id)
            ->orWhere('id_pengajuan', $id)
            ->first();

        if (!$target) {
            return redirect()->route('admin.pembayaran')->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $pengajuan = DB::table('pengajuan')->where('id_pengajuan', $target->id_pengajuan)->first();
        $pelaku = DB::table('pelaku_usaha')->where('id_pelaku_usaha', $pengajuan->id_pelaku_usaha)->first();
        $tarif = $this->getConfiguredTariff($pelaku);
        $gunakanTarifOtomatis = $request->boolean('gunakan_tarif_otomatis');
        if ($gunakanTarifOtomatis && !$tarif) {
            throw ValidationException::withMessages([
                'gunakan_tarif_otomatis' => 'Atur tarif dasar untuk skala usaha ini sebelum menggunakan hitungan otomatis.',
            ]);
        }

        $biayaPerKm = (float) (
            $tarif->biaya_per_km
            ?? $target->biaya_per_km
            ?? TarifPembayaranCalculator::DEFAULT_BIAYA_PER_KM
        );
        $nominalOtomatis = $tarif
            ? TarifPembayaranCalculator::calculate(
                $tarif->nominal_dasar,
                $validated['jarak_km'],
                $biayaPerKm
            )
            : null;
        if (
            !$gunakanTarifOtomatis
            && $nominalOtomatis !== null
            && abs((float) $validated['nominal_tagihan'] - $nominalOtomatis) >= 0.01
            && empty(trim($validated['catatan_perubahan_tagihan'] ?? ''))
        ) {
            throw ValidationException::withMessages([
                'catatan_perubahan_tagihan' => 'Catatan wajib diisi jika nominal tagihan diubah dari hasil perhitungan otomatis.',
            ]);
        }

        $data = [
            'nominal_tagihan' => $gunakanTarifOtomatis ? $nominalOtomatis : $validated['nominal_tagihan'],
            'jarak_km' => $validated['jarak_km'],
            'biaya_per_km' => $tarif ? $biayaPerKm : null,
            'biaya_ditetapkan_manual' => $gunakanTarifOtomatis ? 0 : 1,
            'catatan_perubahan_tagihan' => isset($validated['catatan_perubahan_tagihan'])
                ? trim($validated['catatan_perubahan_tagihan'])
                : null,
            'nominal_pembayaran' => $validated['nominal_pembayaran'] ?? null,
            'metode_pembayaran' => trim($validated['metode_pembayaran']),
            'nama_pengirim' => isset($validated['nama_pengirim']) ? trim($validated['nama_pengirim']) : null,
            'tanggal_pembayaran' => $validated['tanggal_pembayaran'] ?? null,
        ];

        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $data['path_file_bukti'] = $file->store('pembayaran', 'public');
            $data['nama_file_bukti'] = $file->getClientOriginalName();
            $data['ukuran_file_bukti'] = (int) ceil($file->getSize() / 1024);
            $data['informasi_pembayaran'] = 'Bukti pembayaran tersedia';
        }

        DB::table('pembayaran')
            ->where('id_pembayaran', $target->id_pembayaran)
            ->update($data);

        return redirect()->route('admin.pembayaran.show', $target->id_pembayaran)
            ->with('payment_details_saved', true);
    }

    /**
     * 3. Simpan Verifikasi Pembayaran (Validasi server-side dan try-catch error DB)
     */
    public function verify(Request $request, $id)
    {
        // Validasi input form verifikasi
        $request->validate([
            'status_pembayaran' => ['required', Rule::in(['Terverifikasi', 'Belum Terverifikasi'])],
            'catatan_verifikasi' => [
                Rule::requiredIf($request->status_pembayaran === 'Belum Terverifikasi'),
                'nullable',
                'string',
            ],
        ], [
            'status_pembayaran.required' => 'Status pembayaran wajib dipilih.',
            'status_pembayaran.in' => 'Status pembayaran tidak valid.',
            'catatan_verifikasi.required' => 'Catatan verifikasi wajib diisi bila status pembayaran Belum Terverifikasi.',
        ]);

        try {
            $target = DB::table('pembayaran')
                ->where('id_pembayaran', $id)
                ->orWhere('id_pengajuan', $id)
                ->first();

            if (!$target) {
                return redirect()->route('admin.pembayaran')->with('error', 'Data pembayaran tidak ditemukan.');
            }

            // Siapkan ringkasan informasi pembayaran
            $cekNominal = $request->has('cek_nominal_sesuai') ? 1 : 0;
            $cekIdentitas = $request->has('cek_identitas_sesuai') ? 1 : 0;
            $cekBukti = $request->has('cek_bukti_terbaca') ? 1 : 0;
            $status = $request->input('status_pembayaran');
            $catatan = $request->input('catatan_verifikasi');

            // Perbarui data verifikasi pada tabel pembayaran (status pengajuan tidak diubah di sini)
            DB::table('pembayaran')
                ->where('id_pembayaran', $target->id_pembayaran)
                ->update([
                    'id_user' => Auth::id(),
                    'cek_nominal_sesuai' => $cekNominal,
                    'cek_identitas_sesuai' => $cekIdentitas,
                    'cek_bukti_terbaca' => $cekBukti,
                    'status_pembayaran' => $status,
                    'catatan_verifikasi' => $catatan,
                    'tanggal_verifikasi' => now(),
                ]);

            return redirect()->route('admin.pembayaran.show', $target->id_pembayaran)
                ->with('action_status', 'saved')
                ->with('success', 'Verifikasi berhasil disimpan');
        } catch (\Throwable $e) {
            // Tangkap kegagalan database dan kembalikan pesan error persis seperti Frame 06.5
            return redirect()->route('admin.pembayaran.show', $id)
                ->withInput()
                ->with('db_error', 'Perubahan belum tersimpan. Periksa koneksi Anda, lalu coba lagi. Catatan tetap tersedia.');
        }
    }

    /**
     * Pratinjau berkas bukti transfer pembayaran.
     */
    public function previewBukti($id)
    {
        $pembayaran = DB::table('pembayaran')
            ->where('id_pembayaran', $id)
            ->orWhere('id_pengajuan', $id)
            ->first();

        if (!$pembayaran) {
            abort(404, 'Data pembayaran tidak ditemukan.');
        }

        $pengajuan = DB::table('pengajuan')->where('id_pengajuan', $pembayaran->id_pengajuan)->first();
        $pelaku = DB::table('pelaku_usaha')->where('id_pelaku_usaha', $pengajuan->id_pelaku_usaha)->first();

        // 1. Cek di disk public
        if (!empty($pembayaran->path_file_bukti) && Storage::disk('public')->exists($pembayaran->path_file_bukti)) {
            $path = Storage::disk('public')->path($pembayaran->path_file_bukti);
            $mime = mime_content_type($path) ?: 'application/pdf';
            return response()->file($path, [
                'Content-Type' => $mime,
                'Content-Disposition' => 'inline; filename="' . ($pembayaran->nama_file_bukti ?? 'bukti_transfer.pdf') . '"',
            ]);
        }

        // 2. Cek di folder public aplikasi
        if (!empty($pembayaran->path_file_bukti)) {
            $cleanPath = ltrim($pembayaran->path_file_bukti, '/');
            if (file_exists(public_path($cleanPath))) {
                return response()->file(public_path($cleanPath), [
                    'Content-Disposition' => 'inline; filename="' . ($pembayaran->nama_file_bukti ?? 'bukti_transfer.pdf') . '"',
                ]);
            }
        }

        // 3. Fallback dokumen resi bukti pembayaran dummy
        return view('admin.pembayaran-bukti-mockup', [
            'pembayaran' => $pembayaran,
            'pengajuan' => $pengajuan,
            'pelaku' => $pelaku,
        ]);
    }
}
