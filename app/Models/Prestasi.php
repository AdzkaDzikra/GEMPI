<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    protected $table = 'prestasis';

    protected $fillable = [
        'user_id', 'kategori_prestasi_id', 'tingkat_kejuaraan_id',
        'nama_lomba', 'penyelenggara', 'tanggal_lomba', 'juara',
        'pembimbing', 'bukti', 'status', 'catatan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriPrestasi::class, 'kategori_prestasi_id');
    }

    public function tingkat()
    {
        return $this->belongsTo(TingkatKejuaraan::class, 'tingkat_kejuaraan_id');
    }
}