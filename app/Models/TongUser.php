<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TongUser extends Model

{
    protected $table = 'tong_user';
    protected $fillable = ['user_id', 'id_tong', 'alamat_tong'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}


