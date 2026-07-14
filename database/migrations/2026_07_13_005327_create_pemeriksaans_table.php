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

            $table->enum('compartment_1',[
                'Ada Air',
                'Tidak Ada Air'
            ]);

            $table->enum('compartment_2',[
                'Ada Air',
                'Tidak Ada Air'
            ]);

            $table->enum('compartment_3',[
                'Ada Air',
                'Tidak Ada Air'
            ]);

            $table->enum('status',[
                'Layak Beroperasi',
                'Tidak Layak Beroperasi'
            ]);

            $table->string('nama_amt');

            $table->longText('tanda_tangan');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};