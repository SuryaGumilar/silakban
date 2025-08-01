<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LihatLaporanController extends Controller
{
    public function index($id_kelompok)
    {
        // Ambil data kelompok dengan detail bantuan
        $kelompokData = DB::table('kelompok')
            ->join('detail_bantuan', 'kelompok.id_kelompok', '=', 'detail_bantuan.id_kelompok')
            ->where('kelompok.id_kelompok', $id_kelompok)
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

        // Ambil semua laporan untuk kelompok ini
        $laporan = DB::table('laporan')
            ->join('detail_bantuan', 'laporan.id_detail_bantuan', '=', 'detail_bantuan.id_detail_bantuan')
            ->join('pengguna', 'laporan.id_pengguna', '=', 'pengguna.id_pengguna')
            ->where('detail_bantuan.id_kelompok', $id_kelompok)
            ->select(
                'laporan.*',
                'pengguna.nama as pelapor'
            )
            ->orderBy('laporan.tgl_laporan', 'desc')
            ->get();

        // Hitung populasi saat ini berdasarkan laporan
        $populasiSaatIni = $this->hitungPopulasiSaatIni($kelompokData, $laporan);

        return view('admin.laporan.index', compact('kelompokData', 'laporan', 'populasiSaatIni'));
    }

    private function hitungPopulasiSaatIni($kelompokData, $laporan)
    {
        $isUnggas = $kelompokData->jenis_ternak === 'unggas_petelur';
        
        if ($isUnggas) {
            $populasiAwal = $kelompokData->populasi_awal_betina;
            $totalProduksiTelur = 0;
            $populasiSaatIni = $populasiAwal;

            foreach ($laporan as $item) {
                switch ($item->jenis_laporan) {
                    case 'lahir': // untuk unggas = produksi telur
                        $totalProduksiTelur += ($item->jantan + $item->betina);
                        break;
                    case 'mati':
                    case 'hilang':
                    case 'dijual':
                        $populasiSaatIni -= ($item->jantan + $item->betina);
                        break;
                }
            }

            return [
                'total_populasi' => $populasiSaatIni,
                'total_produksi_telur' => $totalProduksiTelur
            ];
        } else {
            $jantanSaatIni = $kelompokData->populasi_awal_jantan;
            $betinaSaatIni = $kelompokData->populasi_awal_betina;

            foreach ($laporan as $item) {
                switch ($item->jenis_laporan) {
                    case 'lahir':
                        $jantanSaatIni += $item->jantan;
                        $betinaSaatIni += $item->betina;
                        break;
                    case 'mati':
                    case 'hilang':
                    case 'dijual':
                        $jantanSaatIni -= $item->jantan;
                        $betinaSaatIni -= $item->betina;
                        break;
                }
            }

            return [
                'jantan' => max(0, $jantanSaatIni),
                'betina' => max(0, $betinaSaatIni),
                'total' => max(0, $jantanSaatIni + $betinaSaatIni)
            ];
        }
    }
}