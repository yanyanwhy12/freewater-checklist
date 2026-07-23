<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            if (Schema::hasColumn('pemeriksaans', 'nama_produk')) {
                $table->string('nama_produk')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        //
    }
};