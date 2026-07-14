<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemeriksaan extends Model
{
    use HasFactory;

    // SAMAKAN DENGAN PHPMYADMIN: Tambahkan huruf 's' di belakangnya
    protected $table = 'pemeriksaans'; 

    protected $fillable = [
        'tanggal',
        'nomor_polisi',
        'jam_gate_in',
        'compartment_1',
        'compartment_2',
        'compartment_3',
        'status',
        'nama_amt',
        'tanda_tangan'
    ];
}