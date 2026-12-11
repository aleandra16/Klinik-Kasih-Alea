<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'resep';

    protected $fillable = [
        'kunjungan_id',
        'tanggal_resep',
        'catatan',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id');
    }

    public function details()
    {
        return $this->hasMany(DetailResep::class, 'resep_id');
    }
}