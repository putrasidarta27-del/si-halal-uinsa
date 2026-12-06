<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TarifPembayaranController extends Controller
{
    protected function getUnreadNotifications($userId)
    {
        $unread = DB::table('notifikasi')
            ->where('id_penerima', $userId)
            ->where('sudah_dibaca', 0)
            ->count();

        return $unread ?: DB::table('notifikasi')->where('sudah_dibaca', 0)->count();
    }

    public function index()
    {
        $user = Auth::user();
        $tarifRows = DB::table('tarif_pembayaran')->get()->keyBy('skala_usaha');

        return view('admin.tarif-pembayaran', [
            'user' => $user,
            'unreadNotifications' => $this->getUnreadNotifications($user->id_user),
            'skalaUsahaList' => config('pilihan.skala_usaha', []),
            'tarifRows' => $tarifRows,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'tarif' => ['required', 'array'],
            'tarif.*' => ['array'],
            'tarif.*.nominal_dasar' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'tarif.*.biaya_per_km' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
        ]);

        $allowedScales = config('pilihan.skala_usaha', []);

        DB::transaction(function () use ($validated, $allowedScales) {
            foreach ($allowedScales as $scale) {
                $values = $validated['tarif'][$scale] ?? [];
                $base = $values['nominal_dasar'] ?? null;
                $perKm = $values['biaya_per_km'] ?? null;
                $key = ['skala_usaha' => $scale];

                if ($base === null) {
                    DB::table('tarif_pembayaran')->where($key)->delete();
                    continue;
                }

                $data = [
                    'nominal_dasar' => $base,
                    'biaya_per_km' => $perKm ?? \App\Support\TarifPembayaranCalculator::DEFAULT_BIAYA_PER_KM,
                    'updated_by' => Auth::id(),
                    'updated_at' => now(),
                ];
                if (!DB::table('tarif_pembayaran')->where($key)->exists()) {
                    $data['created_at'] = now();
                }

                DB::table('tarif_pembayaran')->updateOrInsert($key, $data);
            }
        });

        return redirect()->route('admin.tarif-pembayaran')
            ->with('success', 'Pengaturan tarif berhasil disimpan.');
    }
}
