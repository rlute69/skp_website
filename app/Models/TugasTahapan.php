<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TugasTahapan extends Model
{
    use HasFactory;

    protected $table = 'tugas_tahapan';
    protected $fillable = ['tugas_id', 'urutan', 'judul_tahap', 'deskripsi'];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }
}
