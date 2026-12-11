<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('statistik', function (Blueprint $table) {
            // 'manual' = pakai kolom nilai; selain itu nilai dihitung langsung dari data aplikasi.
            $table->string('sumber', 20)->default('manual')->after('nilai');
        });

        // Baris lama yang labelnya jelas (Siswa/Guru/Laboratorium/Angkatan) langsung dihubungkan ke data asli,
        // supaya angka di Beranda otomatis sama dengan Profil dan Dashboard.
        foreach (['siswa', 'guru', 'laboratorium', 'angkatan'] as $sumber) {
            DB::table('statistik')->whereRaw('LOWER(label) LIKE ?', ['%'.$sumber.'%'])->update(['sumber' => $sumber]);
        }
    }

    public function down(): void
    {
        Schema::table('statistik', function (Blueprint $table) {
            $table->dropColumn('sumber');
        });
    }
};
