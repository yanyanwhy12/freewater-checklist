<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->string('produk_2')->nullable()->change();
            $table->string('compartment_2')->nullable()->change();
            $table->string('foto_kompartemen_2')->nullable()->change();

            $table->string('produk_3')->nullable()->change();
            $table->string('compartment_3')->nullable()->change();
            $table->string('foto_kompartemen_3')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->string('produk_2')->nullable(false)->change();
            $table->string('compartment_2')->nullable(false)->change();
            $table->string('foto_kompartemen_2')->nullable(false)->change();

            $table->string('produk_3')->nullable(false)->change();
            $table->string('compartment_3')->nullable(false)->change();
            $table->string('foto_kompartemen_3')->nullable(false)->change();
        });
    }
};