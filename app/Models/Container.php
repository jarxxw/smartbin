<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Container extends Model
{
    protected $table = 'containers';

    protected $fillable = [
        'kode',
        'id_kecamatan',   // tambahkan ini
        'id_kelurahan',   // tambahkan ini
        'lokasi',
        'latitude',
        'longitude',
        'kapasitas',
        'persen',
        'status',
        'update_waktu'
    ];

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'id_kecamatan', 'id_kecamatan');
    }

    public function kelurahan()
    {
        return $this->belongsTo(Kelurahan::class, 'id_kelurahan', 'id_kelurahan');
    }

    public function penugasan()
{
    return $this->hasOne(\App\Models\Penugasan::class, 'tong_id');
}

}
