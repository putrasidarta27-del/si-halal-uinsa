<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class AuditorNotificationQuery
{
    public static function forUser(int $userId): Builder
    {
        return DB::table('notifikasi')
            ->where('notifikasi.id_penerima', $userId)
            ->where(function (Builder $query) use ($userId) {
                $query->whereNull('notifikasi.id_pengajuan')
                    ->orWhereExists(function (Builder $assignments) use ($userId) {
                        $assignments->selectRaw('1')
                            ->from('penugasan')
                            ->whereColumn('penugasan.id_pengajuan', 'notifikasi.id_pengajuan')
                            ->where('penugasan.id_auditor', $userId);
                    });
            });
    }
}
