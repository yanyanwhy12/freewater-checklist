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
    'jam_gate_in',
    'nomor_polisi',
    'nama_produk', // <-- Tambahkan ini
    'produk_1',
    'compartment_1',
    'foto_kompartemen_1',
    'produk_2',
    'compartment_2',
    'foto_kompartemen_2',
    'produk_3',
    'compartment_3',
    'foto_kompartemen_3',
    'status',
    'nama_amt',
    'tanda_tangan',
    'foto',
    'is_approved',
];

protected $casts = [
    'foto' => 'array', // Mengubah kolom foto menjadi array JSON
];
}