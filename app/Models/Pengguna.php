<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_pengguna', 'nama', 'password', 'no_hp',
        'alamat', 'status', 'id_kecamatan', 'id_kelurahan'
    ];

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'id_kecamatan', 'id_kecamatan');
    }

    public function kelurahan()
    {
        return $this->belongsTo(Kelurahan::class, 'id_kelurahan', 'id_kelurahan');
    }

    // public function scopeAktif($query)
    // {
    //     return $query->where('status', 'Aktif');
    // }
    public function pengguna()
{
    return $this->belongsTo(\App\Models\Pengguna::class, 'pengguna_id');
}


    
}
