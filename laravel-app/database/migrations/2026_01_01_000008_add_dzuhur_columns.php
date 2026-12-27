<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jam_absensi', function (Blueprint $table) {
            $table->time('jam_dzuhur_mulai')->default('11:45:00')->after('jam_masuk_selesai');
            $table->time('jam_dzuhur_selesai')->default('13:30:00')->after('jam_dzuhur_mulai');
        });

        Schema::table('absensi', function (Blueprint $table) {
            $table->time('jam_dzuhur')->nullable()->after('jam_masuk');
        });

        DB::table('jam_absensi')->update([
            'jam_dzuhur_mulai' => '11:45:00',
            'jam_dzuhur_selesai' => '13:30:00',
        ]);
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropColumn('jam_dzuhur');
        });

        Schema::table('jam_absensi', function (Blueprint $table) {
            $table->dropColumn(['jam_dzuhur_mulai', 'jam_dzuhur_selesai']);
        });
    }
};
