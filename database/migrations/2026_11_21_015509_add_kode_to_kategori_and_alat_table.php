<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kategori', function (Blueprint $table) {
            $table->string('kode_kategori', 10)->nullable()->unique()->after('nama_kategori');
        });

        Schema::table('alat', function (Blueprint $table) {
            $table->string('kode_alat', 30)->nullable()->unique()->after('kategori_id');
            $table->unsignedInteger('nomor_barang')->nullable()->after('nama_alat');
            $table->unsignedInteger('nomor_unit')->nullable()->after('nomor_barang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alat', function (Blueprint $table) {
            $table->dropColumn(['kode_alat', 'nomor_barang', 'nomor_unit']);
        });

        Schema::table('kategori', function (Blueprint $table) {
            $table->dropColumn('kode_kategori');
        });
    }
};
