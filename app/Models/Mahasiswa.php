<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswas';
    protected $fillable = ['user_id', 'nim', 'angkatan', 'kelas'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}