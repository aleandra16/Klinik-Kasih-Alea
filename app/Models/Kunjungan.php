<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pasien;
use App\Models\User;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';

    protected $fillable = [
        'pasien_id',
        'user_id',
        'tanggal_kunjungan',
        'keluhan',
        'tekanan_darah',
        'berat_badan',
        'catatan',
    ];

   public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    public function dokter()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function diagnosa()
    {
        return $this->hasMany(Diagnosa::class, 'kunjungan_id');
    }

    public function tindakan()
    {
        return $this->hasMany(Tindakan::class, 'kunjungan_id');
    }

    public function resep()
    {
        return $this->hasMany(Resep::class, 'kunjungan_id');
    }
}

