<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materi';

    protected $fillable = [
        'guru_id',
        'mapel_id',
        'kelas_id',
        'judul',
        'deskripsi',
        'tipe_file',
        'file_path',
        'url_video',
        'tanggal_publish',
        'is_active',
    ];

    protected $casts = [
        'tanggal_publish' => 'datetime',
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

    // 🧑‍🏫 RELATIONS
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

    // ⚙️ METHOD bantu cek status
    public function isPublished()
    {
        return $this->is_active && $this->tanggal_publish && $this->tanggal_publish <= now();
    }
}
