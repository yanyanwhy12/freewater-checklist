<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            // Ubah kolom lama agar boleh NULL (opsional)
            if (Schema::hasColumn('pemeriksaans', 'foto_kompartemen_1')) {
                $table->string('foto_kompartemen_1')->nullable()->change();
            }
            if (Schema::hasColumn('pemeriksaans', 'foto_kompartemen_2')) {
                $table->string('foto_kompartemen_2')->nullable()->change();
            }
            if (Schema::hasColumn('pemeriksaans', 'foto_kompartemen_3')) {
                $table->string('foto_kompartemen_3')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        //
    }
};