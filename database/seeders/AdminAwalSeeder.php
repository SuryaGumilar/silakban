<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AdminAwalSeeder extends Seeder
{
    public function run()
    {
        DB::table('pengguna')->insert([
            // 'id_pengguna' => tidak perlu diisi
            'nama' => 'Admin 1',
            'tgl_lahir' => '1990-01-01',
            'foto' => null,
            'username' => 'admin1',
            'password' => Hash::make('password123'), // selalu hash password!
            'role' => 'admin',
        ]);
    }
}
