<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'foto',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function kelasWali()
    {
        return $this->hasMany(Kelas::class, 'wali_kelas_id');
    }

    public function kelasSiswa()
    {
        return $this->belongsToMany(Kelas::class, 'kelas_siswa', 'siswa_id', 'kelas_id');
    }

    public function guruMapelKelas()
    {
        return $this->hasMany(GuruMapelKelas::class, 'guru_id');
    }

    public function materi()
    {
        return $this->hasMany(Materi::class, 'guru_id');
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'guru_id');
    }

    public function tugasJawaban()
    {
        return $this->hasMany(TugasJawaban::class, 'siswa_id');
    }

    public function nilaiTugas()
    {
        return $this->hasMany(NilaiTugas::class, 'siswa_id');
    }

    public function penilaianGuru()
    {
        return $this->hasMany(Penilaian::class, 'guru_id');
    }

    public function penilaianSiswa()
    {
        return $this->hasMany(Penilaian::class, 'siswa_id');
    }

    public function isguru()
    {
        return $this->role === 'guru';
    }

    public function issiswa()
    {
        return $this->role === 'siswa';
    }
}
