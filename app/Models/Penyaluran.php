<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyaluran extends Model
{
    protected $fillable = [
        'tanggal_penyaluran',
        'nama_penerima',
        'kategori',
        'jumlah',
        'keterangan',
        'foto_path',
    ];

    protected $casts = [
        'tanggal_penyaluran' => 'date',
        'jumlah' => 'decimal:2',
    ];
}
