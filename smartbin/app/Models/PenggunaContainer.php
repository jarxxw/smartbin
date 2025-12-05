<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenggunaContainer extends Model
{
    protected $table = 'pengguna_container';
    protected $fillable = ['id_pengguna', 'container_id'];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function container()
    {
        return $this->belongsTo(Container::class, 'container_id');
    }
}
