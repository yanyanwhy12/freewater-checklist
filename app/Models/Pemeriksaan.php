<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemeriksaan extends Model
{
    use HasFactory;

    protected $table = 'pemeriksaans';

    protected $fillable = [
    'tanggal',
    'nomor_polisi',
    'jam_gate_in',
    'compartment_1',
    'produk_1', //
    'compartment_2',
    'produk_2', //
    'compartment_3',
    'produk_3',
    'status',
    'nama_amt',
    'tanda_tangan',
    'is_approved'
];
}