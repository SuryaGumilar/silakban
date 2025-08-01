<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PetugasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pengguna')->insert([
            'nama' => 'Petugas Satu',
            'tgl_lahir' => '1990-01-01',
            'foto' => null,
            'username' => 'petugas1',
            'password' => Hash::make('password123'),
            'role' => 'petugas',
        ]);
    }
}
