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
        Schema::table('pengembalian', function (Blueprint $table) {
            $table->string('bukti_pembayaran')->nullable()->after('status_pembayaran');
        });

        DB::statement("ALTER TABLE pengembalian MODIFY COLUMN status_pembayaran ENUM('belum_dibayar', 'menunggu_verifikasi', 'lunas') NOT NULL DEFAULT 'belum_dibayar'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE pengembalian MODIFY COLUMN status_pembayaran ENUM('belum_dibayar', 'lunas') NOT NULL DEFAULT 'lunas'");

        Schema::table('pengembalian', function (Blueprint $table) {
            $table->dropColumn('bukti_pembayaran');
        });
    }
};
