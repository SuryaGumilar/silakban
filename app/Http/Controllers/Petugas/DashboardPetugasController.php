<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DetailBantuan;
use App\Models\Laporan;
use App\Models\Kelompok;

class DashboardPetugasController extends Controller
{
    public function index(Request $request)
    {
        // Data untuk dropdown jenis ternak
        $jenisTermak = [
            'semua' => 'Semua',
            'sapi' => 'Sapi',
            'sapi_perah' => 'Sapi Perah',
            'kerbau' => 'Kerbau',
            'domba' => 'Domba',
            'kambing' => 'Kambing',
            'unggas_petelur' => 'Unggas Petelur',
            'produksi_telur' => 'Produksi Telur'
        ];

        // Data untuk dropdown tahun
        $tahunList = Laporan::selectRaw('YEAR(tgl_laporan) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        // Data untuk dropdown kelompok
        $kelompokList = Kelompok::select('id_kelompok', 'nama_kelompok')
            ->orderBy('nama_kelompok')
            ->get();

        // Filter untuk chart
        $selectedJenisTernak = $request->get('jenis_ternak', 'semua');
        $selectedTahun = $request->get('tahun', date('Y'));

        // Data chart
        $chartData = $this->getChartData($selectedJenisTernak, $selectedTahun);

        // Filter untuk tabel laporan
        $selectedKelompok = $request->get('kelompok', 'semua');
        $selectedPeriode = $request->get('periode', 'terbaru');

        // Data tabel laporan
        $laporanData = $this->getLaporanData($selectedKelompok, $selectedPeriode);

        return view('petugas.dashboard', compact(
            'jenisTermak',
            'tahunList',
            'kelompokList',
            'selectedJenisTernak',
            'selectedTahun',
            'selectedKelompok',
            'selectedPeriode',
            'chartData',
            'laporanData'
        ));
    }

    private function getChartData($jenisTernak, $tahun)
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
            $jenisArray = ['sapi', 'sapi_perah', 'kerbau', 'domba', 'kambing', 'unggas_petelur'];
            foreach ($jenisArray as $jenis) {
                $data[$jenis] = $this->calculatePopulasiData($jenis, $tahun, $labels);
            }
        } elseif ($jenisTernak === 'produksi_telur') {
            $data['produksi_telur'] = $this->calculateProduksiTelurData($tahun, $labels);
        } else {
            $data[$jenisTernak] = $this->calculatePopulasiData($jenisTernak, $tahun, $labels);
        }

        return [
            'labels' => $labels,
            'datasets' => $data,
            'type' => $jenisTernak
        ];
    }

    private function calculatePopulasiData($jenisTernak, $tahun, $labels)
    {
        $populasiData = array_fill(0, 48, null);
        
        // Ambil semua detail bantuan untuk jenis ternak ini
        if ($jenisTernak === 'unggas_petelur') {
            $detailBantuanList = DetailBantuan::join('kelompok', 'detail_bantuan.id_kelompok', '=', 'kelompok.id_kelompok')
                ->where('detail_bantuan.jenis_ternak', $jenisTernak)
                ->whereYear('detail_bantuan.updated_at', '<=', $tahun) // Filter berdasarkan tahun
                ->select('detail_bantuan.populasi_awal_betina', 'detail_bantuan.updated_at', 'kelompok.id_kelompok', 'detail_bantuan.id_detail_bantuan')
                ->get();
        } else {
            $detailBantuanList = DetailBantuan::join('kelompok', 'detail_bantuan.id_kelompok', '=', 'kelompok.id_kelompok')
                ->where('detail_bantuan.jenis_ternak', $jenisTernak)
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

    private function calculateProduksiTelurData($tahun, $labels)
    {
        $produksiData = array_fill(0, 48, null);
        
        // PERBAIKAN 1: Ambil detail bantuan berdasarkan tahun yang benar
        $detailBantuanList = DetailBantuan::join('kelompok', 'detail_bantuan.id_kelompok', '=', 'kelompok.id_kelompok')
            ->where('detail_bantuan.jenis_ternak', 'unggas_petelur')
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

    private function getLaporanData($kelompok, $periode)
    {
        $query = Laporan::with(['detailBantuan.kelompok', 'peternak.pengguna', 'pengguna'])
            ->join('detail_bantuan', 'laporan.id_detail_bantuan', '=', 'detail_bantuan.id_detail_bantuan')
            ->join('kelompok', 'detail_bantuan.id_kelompok', '=', 'kelompok.id_kelompok')
            ->select('laporan.*', 'kelompok.nama_kelompok', 'detail_bantuan.jenis_ternak');

        // Filter kelompok
        if ($kelompok !== 'semua') {
            $query->where('kelompok.id_kelompok', $kelompok);
        }

        // Filter periode
        switch ($periode) {
            case '7_hari':
                $query->where('laporan.tgl_laporan', '>=', now()->subDays(7));
                break;
            case '1_bulan':
                $query->where('laporan.tgl_laporan', '>=', now()->subMonth());
                break;
            case '2_bulan':
                $query->where('laporan.tgl_laporan', '>=', now()->subMonths(2));
                break;
        }

        return $query->orderBy('laporan.created_at', 'desc')->paginate(10);
    }
}