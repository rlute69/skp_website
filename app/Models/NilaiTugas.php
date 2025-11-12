<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class NilaiTugas extends Model
{
    use HasFactory;

    protected $table = 'nilai_tugas';
    protected $fillable = [
        'tugas_id', 'siswa_id', 'nilai', 'feedback',
        'tahapan_id', 'guru_id', 'tanggal_nilai'
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }
}
