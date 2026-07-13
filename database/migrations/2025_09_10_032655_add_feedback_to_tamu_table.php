<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cek apakah tabel tamu ada
        if (Schema::hasTable('tamu')) {
            Schema::table('tamu', function (Blueprint $table) {
                // Tambahkan kolom feedback jika belum ada
                if (!Schema::hasColumn('tamu', 'feedback')) {
                    $table->string('feedback')->nullable()->after('keperluan');
                }

                // Tambahkan kolom saran jika belum ada
                if (!Schema::hasColumn('tamu', 'saran')) {
                    $table->text('saran')->nullable()->after('feedback');
                }
            });
        }
    }

    public function down(): void
    {
        // Hapus kolom hanya jika tabel & kolomnya ada
        if (Schema::hasTable('tamu')) {
            Schema::table('tamu', function (Blueprint $table) {
                if (Schema::hasColumn('tamu', 'feedback')) {
                    $table->dropColumn('feedback');
                }
                if (Schema::hasColumn('tamu', 'saran')) {
                    $table->dropColumn('saran');
                }
            });
        }
    }
};
