<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penugasan extends Model
{
    protected $table = 'penugasans';
    protected $fillable = ['pengguna_id', 'tong_id'];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function tong()
    {
        return $this->belongsTo(Container::class, 'tong_id');
    }

    
}
