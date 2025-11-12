<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TugasJawaban extends Model
{
    use HasFactory;

    protected $table = 'tugas_jawaban';
    protected $fillable = [
        'tugas_id', 'siswa_id', 'tahapan_id',
        'file_jawaban', 'catatan', 'tanggal_submit', 'status'
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function tahapan()
    {
        return $this->belongsTo(TugasTahapan::class, 'tahapan_id');
    }
}
