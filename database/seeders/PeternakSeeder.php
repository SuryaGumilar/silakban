<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Pengguna;
use App\Models\Peternak;
use App\Models\Kelompok;
use App\Models\DetailBantuan;

class PeternakSeeder extends Seeder
{
    public function run()
    {
        // Buat kelompok
        $kelompok = Kelompok::create([
            'nama_kelompok' => 'Kelompok Ternak Sejahtera',
            'kecamatan' => 'Sukasari',
            'desa' => 'Sukamaju',
            'alamat' => 'Jl. Ternak No.1',
            'sk_pembentukan' => 'SK123/KTS/2022',
            'tgl_pembentukan' => '2022-01-10',
        ]);

        // Data peternak
        $peternaks = [
            [
                'nama' => 'Adi Susanto',
                'username' => 'adi_ketua',
                'jabatan' => 'ketua',
                'foto' => 'adi.jpg',
                'foto_ktp' => 'ktp_adi.jpg',
            ],
            [
                'nama' => 'Budi Hartono',
                'username' => 'budi_bendahara',
                'jabatan' => 'bendahara',
                'foto' => 'budi.jpg',
                'foto_ktp' => 'ktp_budi.jpg',
            ],
            [
                'nama' => 'Citra Amelia',
                'username' => 'citra_sekretaris',
                'jabatan' => 'sekretaris',
                'foto' => 'citra.jpg',
                'foto_ktp' => 'ktp_citra.jpg',
            ],
        ];

        foreach ($peternaks as $index => $data) {
            $pengguna = Pengguna::create([
                'nama' => $data['nama'],
                'tgl_lahir' => '1985-01-01',
                'foto' => $data['foto'],
                'username' => $data['username'],
                'password' => Hash::make('password123'), // ubah ke hash sesuai standar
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
            'tahun_anggaran' => 2024,
            'sumber_dana' => 'APBN',
            'nomor_proposal' => 'PRO-2024-001',
            'tgl_proposal' => '2024-02-15',
            'nphd' => 'NPHD-2024-01',
            'nomor_nphd' => '123/NB/2024',
            'nomor_ba_serah_terima' => 'BAST-001',
            'tgl_ba_serah_terima' => '2024-03-01',
            'jenis_ternak' => 'sapi',
            'populasi_awal_jantan' => 5,
            'populasi_awal_betina' => 10,
            'total_populasi_awal' => 15,
            'populasi_akhir_jantan' => 4,
            'populasi_akhir_betina' => 12,
            'total_populasi_akhir' => 16,
        ]);
    }
}
