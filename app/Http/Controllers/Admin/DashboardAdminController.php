<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\DetailBantuan;
use App\Models\Laporan;
use App\Models\Kelompok;

class DashboardAdminController extends Controller
{
    public function index(Request $request)
    {   

        // Ambil tahun_anggaran terbaru sebagai sumber data
        $tahunAnggaranTerbaru = DB::table('detail_bantuan')
            ->select('tahun_anggaran')
            ->distinct()
            ->orderBy('tahun_anggaran', 'desc')
            ->first()->tahun_anggaran ?? date('Y');

        // Data untuk dropdown jenis ternak berdasarkan tahun_anggaran terbaru
        $jenisTernakData = DB::table('detail_bantuan')
            ->where('tahun_anggaran', $tahunAnggaranTerbaru)
            ->select('jenis_ternak')
            ->distinct()
            ->pluck('jenis_ternak');

        $jenisTernak = [];
    
        // Cek apakah ada jenis selain unggas_petelur
        $jenisLain = $jenisTernakData->filter(function ($jenis) {
            return $jenis !== 'unggas_petelur';
        });

        if ($jenisLain->isNotEmpty()) {
            $jenisTernak['semua'] = 'Semua';
        }

        // Mapping nama jenis ternak
        $mappingJenis = [
            'sapi' => 'Sapi',
            'sapi_perah' => 'Sapi Perah',
            'kerbau' => 'Kerbau',
            'domba' => 'Domba',
            'kambing' => 'Kambing',
            'unggas_petelur' => 'Unggas Petelur'
        ];

        foreach ($jenisTernakData as $jenis) {
            if (isset($mappingJenis[$jenis])) {
                $jenisTernak[$jenis] = $mappingJenis[$jenis];
            }
        }

        // Cek apakah unggas_petelur sudah punya laporan
        $unggusPetelurPunyaLaporan = DB::table('detail_bantuan')
            ->join('laporan', 'detail_bantuan.id_detail_bantuan', '=', 'laporan.id_detail_bantuan')
            ->where('detail_bantuan.tahun_anggaran', $tahunAnggaranTerbaru)
            ->where('detail_bantuan.jenis_ternak', 'unggas_petelur')
            ->exists();

        if ($unggusPetelurPunyaLaporan) {
            $jenisTernak['produksi_telur'] = 'Produksi Telur';
        }

        // Data untuk dropdown tahun
        $tahunList = Laporan::selectRaw('YEAR(tgl_laporan) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        // Filter untuk chart
        $selectedJenisTernak = $request->get('jenis_ternak', 'semua');
        $selectedTahun = $request->get('tahun', date('Y'));

        // Data chart dengan tahun_anggaran terbaru sebagai sumber data
        $chartData = $this->getChartData($selectedJenisTernak, $selectedTahun, $tahunAnggaranTerbaru);

        // Data untuk dropdown tahun anggaran
        $tahunAnggaranList = DB::table('detail_bantuan')
            ->select('tahun_anggaran')
            ->distinct()
            ->orderBy('tahun_anggaran', 'desc')
            ->pluck('tahun_anggaran');

        $selectedTahunAnggaran = $request->get('tahun_anggaran', $tahunAnggaranList->first() ?? date('Y'));

        // Get summary table data with pagination
        $summaryData = $this->getSummaryData($selectedTahunAnggaran);

        return view('admin.dashboard', compact(
            'jenisTernak',
            'tahunList',
            'tahunAnggaranList',
            'selectedJenisTernak',
            'selectedTahun',
            'selectedTahunAnggaran',
            'chartData',
            'summaryData',
        ));
    }

    private function getChartData($jenisTernak, $tahun, $tahunAnggaranTerbaru)
    {
        // Labels untuk 12 bulan dengan 4 minggu setiap bulan
        $labels = [];
        $bulanNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Oct', 'Nov', 'Des'];
        
        foreach ($bulanNames as $bulan) {
            for ($minggu = 1; $minggu <= 4; $minggu++) {
                $labels[] = $bulan . ' M' . $minggu;
            }
        }
        
        $data = [];

        if ($jenisTernak === 'semua') {
            // Ambil semua jenis ternak dari tahun_anggaran terbaru kecuali unggas_petelur
            $jenisArray = DB::table('detail_bantuan')
                ->where('tahun_anggaran', $tahunAnggaranTerbaru)
                ->where('jenis_ternak', '!=', 'unggas_petelur')
                ->select('jenis_ternak')
                ->distinct()
                ->pluck('jenis_ternak')
                ->toArray();

            foreach ($jenisArray as $jenis) {
                $data[$jenis] = $this->calculatePopulasiData($jenis, $tahun, $labels, $tahunAnggaranTerbaru);
            }
        } elseif ($jenisTernak === 'produksi_telur') {
            $data['produksi_telur'] = $this->calculateProduksiTelurData($tahun, $labels, $tahunAnggaranTerbaru);
        } else {
            $data[$jenisTernak] = $this->calculatePopulasiData($jenisTernak, $tahun, $labels, $tahunAnggaranTerbaru);
        }

        return [
            'labels' => $labels,
            'datasets' => $data,
            'type' => $jenisTernak
        ];
    }

    private function calculatePopulasiData($jenisTernak, $tahun, $labels, $tahunAnggaranTerbaru)
    {
        $populasiData = array_fill(0, 48, null);
        
        // Ambil semua detail bantuan untuk jenis ternak ini
        if ($jenisTernak === 'unggas_petelur') {
            $detailBantuanList = DetailBantuan::join('kelompok', 'detail_bantuan.id_kelompok', '=', 'kelompok.id_kelompok')
                ->where('detail_bantuan.jenis_ternak', $jenisTernak)
                ->where('detail_bantuan.tahun_anggaran', $tahunAnggaranTerbaru)
                ->whereYear('detail_bantuan.updated_at', '<=', $tahun) // Filter berdasarkan tahun
                ->select('detail_bantuan.populasi_awal_betina', 'detail_bantuan.updated_at', 'kelompok.id_kelompok', 'detail_bantuan.id_detail_bantuan')
                ->get();
        } else {
            $detailBantuanList = DetailBantuan::join('kelompok', 'detail_bantuan.id_kelompok', '=', 'kelompok.id_kelompok')
                ->where('detail_bantuan.jenis_ternak', $jenisTernak)
                ->where('detail_bantuan.tahun_anggaran', $tahunAnggaranTerbaru)
                ->whereYear('detail_bantuan.updated_at', '<=', $tahun) // Filter berdasarkan tahun
                ->select('detail_bantuan.total_populasi_awal', 'detail_bantuan.updated_at', 'kelompok.id_kelompok', 'detail_bantuan.id_detail_bantuan')
                ->get();
        }

        if ($detailBantuanList->isEmpty()) {
            return $populasiData;
        }

        // Hitung untuk setiap periode mingguan
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            for ($minggu = 1; $minggu <= 4; $minggu++) {
                $index = ($bulan - 1) * 4 + ($minggu - 1);
                
                // Hitung tanggal range untuk minggu ini
                $startDate = date('Y-m-d', mktime(0, 0, 0, $bulan, ($minggu - 1) * 7 + 1, $tahun));
                $endDate = date('Y-m-d', mktime(0, 0, 0, $bulan, $minggu * 7, $tahun));
                
                $totalPopulasi = 0;
                $adaData = false;
                
                // Cari kelompok yang memiliki detail bantuan
                $kelompokIds = $detailBantuanList->pluck('id_kelompok')->unique();
                
                foreach ($kelompokIds as $kelompokId) {
                    // PERBAIKAN: Cari laporan yang ada di periode ini (bukan sampai periode ini)
                    $laporanDiPeriode = Laporan::join('detail_bantuan', 'laporan.id_detail_bantuan', '=', 'detail_bantuan.id_detail_bantuan')
                        ->where('detail_bantuan.jenis_ternak', $jenisTernak)
                        ->where('detail_bantuan.id_kelompok', $kelompokId)
                        ->where('detail_bantuan.tahun_anggaran', $tahunAnggaranTerbaru)
                        ->whereBetween('laporan.tgl_laporan', [$startDate, $endDate]) // Laporan di periode ini
                        ->orderBy('laporan.created_at', 'desc')
                        ->first();
                    
                    if ($laporanDiPeriode) {
                        // Ada laporan di periode ini, gunakan data dari laporan
                        if ($jenisTernak === 'unggas_petelur') {
                            $populasiKelompok = $laporanDiPeriode->populasi_akhir_betina ?? 0;
                        } else {
                            $populasiKelompok = $laporanDiPeriode->total_populasi_akhir ?? 0;
                        }
                        $totalPopulasi += $populasiKelompok;
                        $adaData = true;
                    } else {
                        // Tidak ada laporan di periode ini
                        // PERBAIKAN: Cek apakah ini adalah periode pertama bantuan dimulai
                        $detailBantuan = $detailBantuanList->where('id_kelompok', $kelompokId)->first();
                        
                        if ($detailBantuan) {
                            $tanggalBantuan = date('Y-m-d', strtotime($detailBantuan->updated_at));
                            
                            // Jika bantuan dimulai di periode ini, gunakan populasi awal
                            if ($tanggalBantuan >= $startDate && $tanggalBantuan <= $endDate) {
                                if ($jenisTernak === 'unggas_petelur') {
                                    $populasiKelompok = $detailBantuan->populasi_awal_betina ?? 0;
                                } else {
                                    $populasiKelompok = $detailBantuan->total_populasi_awal ?? 0;
                                }
                                $totalPopulasi += $populasiKelompok;
                                $adaData = true;
                            }
                            // Jika bantuan sudah dimulai sebelumnya tapi tidak ada laporan di periode ini,
                            // tidak tampilkan data (biarkan null) - ini yang memperbaiki masalah garis konstan
                        }
                    }
                }
                
                // Set data hanya jika benar-benar ada data di periode ini
                if ($adaData && $totalPopulasi >= 0) {
                    $populasiData[$index] = $totalPopulasi;
                }
            }
        }

        return $populasiData;
    }

    private function calculateProduksiTelurData($tahun, $labels, $tahunAnggaranTerbaru)
    {
        $produksiData = array_fill(0, 48, null);
        
        // PERBAIKAN 1: Ambil detail bantuan berdasarkan tahun yang benar
        $detailBantuanList = DetailBantuan::join('kelompok', 'detail_bantuan.id_kelompok', '=', 'kelompok.id_kelompok')
            ->where('detail_bantuan.jenis_ternak', 'unggas_petelur')
            ->where('detail_bantuan.tahun_anggaran', $tahunAnggaranTerbaru)
            ->whereYear('detail_bantuan.updated_at', '<=', $tahun) // Pastikan filter tahun benar
            ->select('detail_bantuan.populasi_awal_jantan', 'detail_bantuan.updated_at', 'kelompok.id_kelompok', 'detail_bantuan.id_detail_bantuan')
            ->get();

        if ($detailBantuanList->isEmpty()) {
            return $produksiData;
        }

        // PERBAIKAN 2: Untuk produksi telur, logikanya berbeda - ini adalah PRODUKSI bukan POPULASI
        // Kita hanya perlu menghitung produksi telur berdasarkan laporan, bukan akumulasi populasi
        
        $laporanList = Laporan::join('detail_bantuan', 'laporan.id_detail_bantuan', '=', 'detail_bantuan.id_detail_bantuan')
            ->where('detail_bantuan.jenis_ternak', 'unggas_petelur')
            ->where('detail_bantuan.tahun_anggaran', $tahunAnggaranTerbaru)
            ->whereYear('laporan.tgl_laporan', $tahun)
            ->orderBy('laporan.tgl_laporan')
            ->orderBy('laporan.created_at')
            ->select('laporan.*', 'detail_bantuan.id_kelompok')
            ->get();

        // PERBAIKAN 3: Hitung produksi telur per periode
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            for ($minggu = 1; $minggu <= 4; $minggu++) {
                $index = ($bulan - 1) * 4 + ($minggu - 1);
                
                // Hitung tanggal range untuk minggu ini
                $startDate = date('Y-m-d', mktime(0, 0, 0, $bulan, ($minggu - 1) * 7 + 1, $tahun));
                $endDate = date('Y-m-d', mktime(0, 0, 0, $bulan, $minggu * 7, $tahun));
                
                // PERBAIKAN 4: Untuk produksi telur, gunakan populasi_akhir_jantan sebagai produksi telur
                // (sesuai keterangan awal: populasi_akhir_jantan = jumlah telur yang diproduksi)
                $totalProduksi = 0;
                $adaLaporan = false;
                
                // Cari semua kelompok yang memiliki detail bantuan unggas_petelur
                $kelompokIds = $detailBantuanList->pluck('id_kelompok')->unique();
                
                foreach ($kelompokIds as $kelompokId) {
                    // Ambil laporan produksi telur terbaru untuk kelompok ini di periode ini
                    $laporanProduksi = Laporan::join('detail_bantuan', 'laporan.id_detail_bantuan', '=', 'detail_bantuan.id_detail_bantuan')
                        ->where('detail_bantuan.jenis_ternak', 'unggas_petelur')
                        ->where('detail_bantuan.id_kelompok', $kelompokId)
                        ->where('detail_bantuan.tahun_anggaran', $tahunAnggaranTerbaru)
                        ->whereBetween('laporan.tgl_laporan', [$startDate, $endDate])
                        ->orderBy('laporan.created_at', 'desc')
                        ->first();
                    
                    if ($laporanProduksi) {
                        // PERBAIKAN 5: Gunakan populasi_akhir_jantan sebagai produksi telur
                        $totalProduksi += $laporanProduksi->populasi_akhir_jantan ?? 0;
                        $adaLaporan = true;
                    }
                }
                
                // Set data hanya jika ada laporan produksi
                if ($adaLaporan && $totalProduksi > 0) {
                    $produksiData[$index] = $totalProduksi;
                }
            }
        }
        
        return $produksiData;
    }

    private function getSummaryData($tahunAnggaran = null)
    {
        $query = DB::table('detail_bantuan')
        ->join('kelompok', 'detail_bantuan.id_kelompok', '=', 'kelompok.id_kelompok')
        ->leftJoin('laporan', 'detail_bantuan.id_detail_bantuan', '=', 'laporan.id_detail_bantuan')
        ->select([
            'kelompok.id_kelompok',
            'kelompok.nama_kelompok',
            'detail_bantuan.tahun_anggaran',
            'detail_bantuan.jenis_ternak',
            'detail_bantuan.populasi_awal_jantan',
            'detail_bantuan.populasi_awal_betina',
            'detail_bantuan.total_populasi_awal',
            'detail_bantuan.id_detail_bantuan'
        ])
        ->selectRaw('
            COALESCE(SUM(CASE WHEN laporan.jenis_laporan = "lahir" THEN laporan.jantan + laporan.betina END), 0) as total_lahir,
            COALESCE(SUM(CASE WHEN laporan.jenis_laporan = "mati" THEN laporan.jantan + laporan.betina END), 0) as total_mati,
            COALESCE(SUM(CASE WHEN laporan.jenis_laporan = "hilang" THEN laporan.jantan + laporan.betina END), 0) as total_hilang,
            COALESCE(SUM(CASE WHEN laporan.jenis_laporan = "dijual" THEN laporan.jantan + laporan.betina END), 0) as total_dijual,
            COALESCE(SUM(CASE WHEN laporan.jenis_laporan = "lahir" AND detail_bantuan.jenis_ternak = "unggas_petelur" THEN laporan.jantan END), 0) as produksi_telur,
            COALESCE((
                SELECT l2.populasi_akhir_jantan 
                FROM laporan l2 
                WHERE l2.id_detail_bantuan = detail_bantuan.id_detail_bantuan 
                ORDER BY l2.created_at DESC 
                LIMIT 1
            ), 0) as populasi_akhir_jantan,
            COALESCE((
                SELECT l3.populasi_akhir_betina 
                FROM laporan l3 
                WHERE l3.id_detail_bantuan = detail_bantuan.id_detail_bantuan 
                ORDER BY l3.created_at DESC 
                LIMIT 1
            ), 0) as populasi_akhir_betina,
            COALESCE((
                SELECT l4.total_populasi_akhir 
                FROM laporan l4 
                WHERE l4.id_detail_bantuan = detail_bantuan.id_detail_bantuan 
                ORDER BY l4.created_at DESC 
                LIMIT 1
            ), 0) as total_populasi_akhir,
            COUNT(laporan.id_laporan) as has_reports
        ');

        if ($tahunAnggaran && $tahunAnggaran !== 'semua') {
            $query->where('detail_bantuan.tahun_anggaran', $tahunAnggaran);
        }
        
        return $query
            ->groupBy([
                'kelompok.id_kelompok',
                'kelompok.nama_kelompok',
                'detail_bantuan.tahun_anggaran',
                'detail_bantuan.jenis_ternak',
                'detail_bantuan.populasi_awal_jantan',
                'detail_bantuan.populasi_awal_betina',
                'detail_bantuan.total_populasi_awal',
                'detail_bantuan.id_detail_bantuan'
            ])
            ->orderBy('kelompok.nama_kelompok')
            ->paginate(10);
    }
}