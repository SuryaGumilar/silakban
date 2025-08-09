<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Kelompok;
use App\Models\Pengguna;
use App\Models\Peternak;
use App\Models\DetailBantuan;

class KelompokSeeder extends Seeder
{
    public function run()
    {
        // Buat kelompok
        $kelompok = Kelompok::create([
            'nama_kelompok' => 'Kelompok Tani Makmur',
            'kecamatan' => 'Cipedes',
            'desa' => 'Mekarjaya',
            'alamat' => 'Jl. Pertanian No.88',
            'sk_pembentukan' => 'SK456/KTM/2021',
            'tgl_pembentukan' => '2021-08-25',
        ]);

        // Data peternak
        $peternaks = [
            [
                'nama' => 'Eka Wijaya',
                'username' => 'eka_ketua',
                'jabatan' => 'ketua',
                'foto' => 'eka.jpg',
                'foto_ktp' => 'ktp_eka.jpg',
            ],
            [
                'nama' => 'Fitriani Putri',
                'username' => 'fitri_bendahara',
                'jabatan' => 'bendahara',
                'foto' => 'fitri.jpg',
                'foto_ktp' => 'ktp_fitri.jpg',
            ],
            [
                'nama' => 'Gilang Pratama',
                'username' => 'gilang_sekretaris',
                'jabatan' => 'sekretaris',
                'foto' => 'gilang.jpg',
                'foto_ktp' => 'ktp_gilang.jpg',
            ],
        ];

        foreach ($peternaks as $data) {
            $pengguna = Pengguna::create([
                'nama' => $data['nama'],
                'tgl_lahir' => '1990-06-15',
                'foto' => $data['foto'],
                'username' => $data['username'],
                'password' => Hash::make('password123'),
                'role' => 'peternak',
            ]);

            Peternak::create([
                'id_pengguna' => $pengguna->id_pengguna,
                'id_kelompok' => $kelompok->id_kelompok,
                'jabatan' => $data['jabatan'],
                'foto_ktp' => $data['foto_ktp'],
            ]);
        }

        // Buat detail bantuan
        DetailBantuan::create([
            'id_kelompok' => $kelompok->id_kelompok,
            'tahun_anggaran' => 2023,
            'sumber_dana' => 'DAU',
            'nomor_proposal' => 'PRO-2023-015',
            'tgl_proposal' => '2023-04-20',
            'nphd' => 'NPHD-2023-05',
            'nomor_nphd' => '456/DAU/2023',
            'nomor_ba_serah_terima' => 'BAST-015',
            'tgl_ba_serah_terima' => '2023-06-10',
            'jenis_ternak' => 'unggas_petelur',
            'populasi_awal_jantan' => 0,
            'populasi_awal_betina' => 7,
            'total_populasi_awal' => 7,
        ]);
    }
}

