<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $fillable = [
        'guru_id',
        'mapel_id',
        'kelas_id',
        'judul',
        'deskripsi',
        'tipe_tugas',
        'tanggal_publish',
        'tenggat_waktu',
        'is_active',
    ];

    protected $casts = [
        'tanggal_publish' => 'datetime',
        'tenggat_waktu' => 'datetime',
        'is_active' => 'boolean',
    ];

    // 🧩 SCOPES
    public function scopePublished($query)
    {
        return $query->where('tanggal_publish', '<=', Carbon::now())
                     ->where('is_active', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ⚙️ RELATIONS
    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function tahapan()
    {
        return $this->hasMany(TugasTahapan::class, 'tugas_id');
    }

    public function jawaban()
    {
        return $this->hasMany(TugasJawaban::class, 'tugas_id');
    }

    public function nilai()
    {
        return $this->hasMany(NilaiTugas::class, 'tugas_id');
    }

    // 🧠 METHOD bantu cek status deadline
    public function isOpen()
    {
        return $this->is_active
            && $this->tanggal_publish
            && $this->tanggal_publish <= now()
            && (!$this->tenggat_waktu || now() <= $this->tenggat_waktu);
    }

    public function isExpired()
    {
        return $this->tenggat_waktu && now() > $this->tenggat_waktu;
    }
}
