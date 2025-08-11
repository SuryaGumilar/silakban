<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LihatLaporanController extends Controller
{
    public function index($id_detail_bantuan)
    {
        // Ambil data kelompok dengan detail bantuan
        $kelompokData = DB::table('kelompok')
            ->join('detail_bantuan', 'kelompok.id_kelompok', '=', 'detail_bantuan.id_kelompok')
            ->where('detail_bantuan.id_detail_bantuan', $id_detail_bantuan)
            ->select(
                'kelompok.*',
                'detail_bantuan.tahun_anggaran',
                'detail_bantuan.jenis_ternak',
                'detail_bantuan.populasi_awal_jantan',
                'detail_bantuan.populasi_awal_betina',
                'detail_bantuan.total_populasi_awal',
                'detail_bantuan.id_detail_bantuan'
            )
            ->first();

        if (!$kelompokData) {
            return redirect()->back()->with('error', 'Data kelompok tidak ditemukan');
        }

        // // Ambil semua laporan untuk kelompok ini dengan pagination
        // $laporan = DB::table('laporan')
        //     ->join('detail_bantuan', 'laporan.id_detail_bantuan', '=', 'detail_bantuan.id_detail_bantuan')
        //     ->join('peternak', 'laporan.id_peternak', '=', 'peternak.id_peternak')
        //     ->join('pengguna', 'peternak.id_pengguna', '=', 'pengguna.id_pengguna')
        //     ->where('detail_bantuan.id_detail_bantuan', $id_detail_bantuan)
        //     ->select(
        //         'laporan.*',
        //         'pengguna.nama as pelapor',
        //     )
        //     ->orderBy('laporan.created_at', 'desc')
        //     ->paginate(15);
        $laporan = DB::table('laporan')
    ->join('detail_bantuan', 'laporan.id_detail_bantuan', '=', 'detail_bantuan.id_detail_bantuan')
    ->join('peternak', 'laporan.id_peternak', '=', 'peternak.id_peternak')
    ->join('pengguna as pelapor_user', 'peternak.id_pengguna', '=', 'pelapor_user.id_pengguna')
    ->leftJoin('pengguna as validator_user', 'laporan.id_pengguna', '=', 'validator_user.id_pengguna')
    ->where('detail_bantuan.id_detail_bantuan', $id_detail_bantuan)
    ->select(
        'laporan.*',
        'pelapor_user.nama as pelapor',
        'validator_user.nama as validator'
    )
    ->orderBy('laporan.created_at', 'desc')
    ->paginate(15);


        // Proses data laporan dengan populasi running
        $laporanData = $this->processLaporanData($kelompokData, $laporan);

        return view('admin.laporan.index', compact('kelompokData', 'laporan', 'laporanData'));
    }

    private function processLaporanData($kelompokData, $laporan)
    {
        $isUnggas = $kelompokData->jenis_ternak === 'unggas_petelur';
        $processedData = [];
        
        foreach ($laporan as $item) {
            $processedItem = (object) [
                'id_laporan' => $item->id_laporan,
                'tgl_laporan' => $item->tgl_laporan,
                'tgl_kejadian' => $item->tgl_kejadian,
                'jenis_laporan' => $item->jenis_laporan,
                'pelapor' => $item->pelapor,
                'keterangan' => $item->keterangan,
                'foto_laporan' => $item->foto_laporan,
                'foto_monitoring' => $item->foto_monitoring,
                'catatan_petugas' => $item->catatan_petugas,
                'validator' => $item->validator,
                'jantan' => $item->jantan,
                'betina' => $item->betina,
            ];

            // Ambil populasi saat ini dari database (kolom populasi_akhir_*)
            if ($isUnggas) {
                $processedItem->populasi_saat_ini = [
                    'total_pop' => $item->populasi_akhir_betina ?? 0,
                    'total_prod_telur' => $item->populasi_akhir_jantan ?? 0
                ];
            } else {
                $processedItem->populasi_saat_ini = [
                    'jantan' => $item->populasi_akhir_jantan ?? 0,
                    'betina' => $item->populasi_akhir_betina ?? 0,
                    'total' => $item->total_populasi_akhir ?? 0
                ];
            }

            // Hitung nilai untuk laporan perkembangan
            $processedItem->laporan_perkembangan = [
                'lahir' => $item->jenis_laporan === 'lahir' ? ($item->jantan + $item->betina) : 0,
                'mati' => $item->jenis_laporan === 'mati' ? ($item->jantan + $item->betina) : 0,
                'hilang' => $item->jenis_laporan === 'hilang' ? ($item->jantan + $item->betina) : 0,
                'dijual' => $item->jenis_laporan === 'dijual' ? ($item->jantan + $item->betina) : 0
            ];

            $processedData[] = $processedItem;
        }

        return $processedData;
    }
}