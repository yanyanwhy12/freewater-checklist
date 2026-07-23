<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->time('jam_gate_in');
            $table->string('nomor_polisi');
            $table->string('nama_amt');

            // --- SECTION KOMPARTEMEN (Min 2, Max 3) ---
            $table->enum('compartment_1', ['Not Dry & Clean', 'Dry & Clean']);
            $table->string('foto_kompartemen_1'); // Wajib

            $table->enum('compartment_2', ['Not Dry & Clean', 'Dry & Clean']);
            $table->string('foto_kompartemen_2'); // Wajib

            $table->enum('compartment_3', ['Not Dry & Clean', 'Dry & Clean'])->nullable(); // Opsional
            $table->string('foto_kompartemen_3')->nullable(); // Opsional

            // --- SECTION PRODUK (Dipisah dari kompartemen) ---
            $table->string('nama_produk');
            $table->string('kategori_produk')->nullable();
            $table->text('catatan_produk')->nullable();

            // --- SECTION STATUS & VERIFIKASI ---
            $table->enum('status', [
                'Layak Beroperasi',
                'Tidak Layak Beroperasi'
            ]);
            $table->longText('tanda_tangan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};