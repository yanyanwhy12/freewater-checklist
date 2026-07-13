<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemeriksaan extends Model
{
    use HasFactory;

    protected $fillable = [

        'tanggal',

        'jam_gate_in',

        'nomor_polisi',

        'compartment_1',

        'compartment_2',

        'compartment_3',

        'status',

        'nama_amt',

        'tanda_tangan'

    ];
}
