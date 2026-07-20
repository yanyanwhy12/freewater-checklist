<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->string('produk_1')->nullable()->after('compartment_1');
            $table->string('produk_2')->nullable()->after('compartment_2');
            $table->string('produk_3')->nullable()->after('compartment_3');
        });
    }

    public function down(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->dropColumn(['produk_1', 'produk_2', 'produk_3']);
        });
    }
};