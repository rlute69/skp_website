<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // === GURU (ADMIN) DEFAULT ===
        User::create([
            'nama' => 'Guru Mimin',
            'email' => 'admin@skp.sch.id',
            'password' => Hash::make('admin123'),
            'role' => 'guru', // guru adalah admin
        ]);

        // === SISWA CONTOH ===
        User::create([
            'nama' => 'Cah Siswa',
            'email' => 'siswa@skp.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
        ]);
    }
}
