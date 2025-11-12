<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran';
    protected $fillable = ['nama_mapel', 'deskripsi'];

    public function guruMapelKelas()
    {
        return $this->hasMany(GuruMapelKelas::class, 'mapel_id');
    }

    public function materi()
    {
        return $this->hasMany(Materi::class, 'mapel_id');
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'mapel_id');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'mapel_id');
    }
}
