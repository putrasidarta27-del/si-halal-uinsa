<?php

namespace Tests\Feature;

use App\Support\AuditorNotificationQuery;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AuditorNotificationScopeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
        ]);
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->increments('id_notifikasi');
            $table->unsignedBigInteger('id_penerima');
            $table->unsignedBigInteger('id_pengajuan')->nullable();
            $table->boolean('sudah_dibaca')->default(false);
        });

        Schema::create('penugasan', function (Blueprint $table) {
            $table->increments('id_penugasan');
            $table->unsignedBigInteger('id_auditor');
            $table->unsignedBigInteger('id_pengajuan');
        });
    }

    public function test_auditor_only_sees_notifications_for_their_active_assignments(): void
    {
        DB::table('notifikasi')->insert([
            ['id_notifikasi' => 1, 'id_penerima' => 6, 'id_pengajuan' => 10, 'sudah_dibaca' => 0],
            ['id_notifikasi' => 2, 'id_penerima' => 6, 'id_pengajuan' => 11, 'sudah_dibaca' => 0],
            ['id_notifikasi' => 3, 'id_penerima' => 7, 'id_pengajuan' => 10, 'sudah_dibaca' => 0],
        ]);
        DB::table('penugasan')->insert([
            ['id_penugasan' => 1, 'id_auditor' => 7, 'id_pengajuan' => 10],
            ['id_penugasan' => 2, 'id_auditor' => 6, 'id_pengajuan' => 11],
        ]);

        $yusufNotificationIds = AuditorNotificationQuery::forUser(6)
            ->orderBy('id_notifikasi')
            ->pluck('id_notifikasi')
            ->all();
        $hamdalahNotificationIds = AuditorNotificationQuery::forUser(7)
            ->orderBy('id_notifikasi')
            ->pluck('id_notifikasi')
            ->all();

        $this->assertSame([2], $yusufNotificationIds);
        $this->assertSame([3], $hamdalahNotificationIds);

        AuditorNotificationQuery::forUser(6)
            ->where('id_notifikasi', 1)
            ->update(['sudah_dibaca' => 1]);

        $this->assertSame(0, DB::table('notifikasi')->where('id_notifikasi', 1)->value('sudah_dibaca'));
    }
}
