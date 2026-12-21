<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('photo_path')->nullable()->after('description');
        });

        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE reports MODIFY COLUMN status ENUM('baru', 'diverifikasi', 'diproses', 'selesai', 'ditolak') NOT NULL DEFAULT 'baru'");
            DB::statement("ALTER TABLE report_updates MODIFY COLUMN status ENUM('baru', 'diverifikasi', 'diproses', 'selesai', 'ditolak') NOT NULL");
        } else {
            Schema::table('reports', function (Blueprint $table) {
                $table->enum('status', ['baru', 'diverifikasi', 'diproses', 'selesai', 'ditolak'])->default('baru')->change();
            });

            Schema::table('report_updates', function (Blueprint $table) {
                $table->enum('status', ['baru', 'diverifikasi', 'diproses', 'selesai', 'ditolak'])->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("UPDATE reports SET status = 'diproses' WHERE status = 'diverifikasi'");
            DB::statement("UPDATE report_updates SET status = 'diproses' WHERE status = 'diverifikasi'");
            DB::statement("ALTER TABLE reports MODIFY COLUMN status ENUM('baru', 'diproses', 'selesai', 'ditolak') NOT NULL DEFAULT 'baru'");
            DB::statement("ALTER TABLE report_updates MODIFY COLUMN status ENUM('baru', 'diproses', 'selesai', 'ditolak') NOT NULL");
        } else {
            DB::table('reports')->where('status', 'diverifikasi')->update(['status' => 'diproses']);
            DB::table('report_updates')->where('status', 'diverifikasi')->update(['status' => 'diproses']);

            Schema::table('reports', function (Blueprint $table) {
                $table->enum('status', ['baru', 'diproses', 'selesai', 'ditolak'])->default('baru')->change();
            });

            Schema::table('report_updates', function (Blueprint $table) {
                $table->enum('status', ['baru', 'diproses', 'selesai', 'ditolak'])->change();
            });
        }

        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn('photo_path');
        });
    }
};
