<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardAdminController extends Controller
{
    public function index(Request $request)
    {
        // Get available years from laporan table
        $availableYears = DB::table('laporan')
            ->selectRaw('YEAR(tgl_laporan) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        // Get chart data based on filters
        $chartData = $this->getChartData($request);
        
        // Get summary table data with pagination
        $summaryData = $this->getSummaryData();

        return view('admin.dashboard', compact('availableYears', 'chartData', 'summaryData'));
    }

    public function getChartDataAjax(Request $request)
    {
        $chartData = $this->getChartData($request);
        return response()->json($chartData);
    }

    private function getChartData(Request $request)
    {
        $jenisTermak = $request->get('jenis_ternak', 'semua');
        $tahunLaporan = $request->get('tahun_laporan', date('Y'));

        $months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        if ($jenisTermak === 'semua') {
            return $this->getChartDataAllTypes($tahunLaporan, $months);
        } elseif ($jenisTermak === 'produksi_telur') {
            return $this->getChartDataProduksiTelur($tahunLaporan, $months);
        } else {
            return $this->getChartDataSingleType($jenisTermak, $tahunLaporan, $months);
        }
    }

    private function getChartDataAllTypes($tahunLaporan, $months)
    {
        $jenisTermakList = ['sapi', 'sapi_perah', 'kerbau', 'domba', 'kambing', 'unggas_petelur'];
        $datasets = [];
        $colors = [
            'sapi' => '#FF6384',
            'sapi_perah' => '#36A2EB',
            'kerbau' => '#FFCE56',
            'domba' => '#4BC0C0',
            'kambing' => '#9966FF',
            'unggas_petelur' => '#FF9F40'
        ];

        foreach ($jenisTermakList as $jenis) {
            $data = [];
            
            // Get initial population
            $populasiAwal = DB::table('detail_bantuan')
                ->where('jenis_ternak', $jenis)
                ->where('tahun_anggaran', $tahunLaporan)
                ->sum('total_populasi_awal') ?: 0;

            $currentPopulation = $populasiAwal;
            
            for ($month = 1; $month <= 12; $month++) {
                if ($month == 1) {
                    $data[] = $currentPopulation;
                } else {
                    // Get laporan data for this month
                    $laporanData = DB::table('laporan')
                        ->join('detail_bantuan', 'laporan.id_detail_bantuan', '=', 'detail_bantuan.id_detail_bantuan')
                        ->where('detail_bantuan.jenis_ternak', $jenis)
                        ->whereYear('laporan.tgl_laporan', $tahunLaporan)
                        ->whereMonth('laporan.tgl_laporan', $month)
                        ->selectRaw('
                            jenis_laporan,
                            SUM(jantan + betina) as total
                        ')
                        ->groupBy('jenis_laporan')
                        ->get()
                        ->keyBy('jenis_laporan');

                    $lahir = $laporanData->get('lahir')->total ?? 0;
                    $mati = $laporanData->get('mati')->total ?? 0;
                    $hilang = $laporanData->get('hilang')->total ?? 0;
                    $dijual = $laporanData->get('dijual')->total ?? 0;

                    $currentPopulation = $currentPopulation + $lahir - $mati - $hilang - $dijual;
                    $data[] = max(0, $currentPopulation); // Prevent negative values
                }
            }

            $datasets[] = [
                'label' => ucfirst(str_replace('_', ' ', $jenis)),
                'data' => $data,
                'borderColor' => $colors[$jenis],
                'backgroundColor' => $colors[$jenis] . '20',
                'fill' => false,
                'tension' => 0.4
            ];
        }

        return [
            'labels' => $months,
            'datasets' => $datasets,
            'maxY' => 200,
            'note' => 'Data perubahan populasi mulai dicatat sejak Agustus 2025'
        ];
    }

    private function getChartDataProduksiTelur($tahunLaporan, $months)
    {
        $data = [];
        
        for ($month = 1; $month <= 12; $month++) {
            // Produksi telur dihitung dari jantan laporan 'lahir' pada unggas_petelur
            $produksi = DB::table('laporan')
                ->join('detail_bantuan', 'laporan.id_detail_bantuan', '=', 'detail_bantuan.id_detail_bantuan')
                ->where('detail_bantuan.jenis_ternak', 'unggas_petelur')
                ->where('laporan.jenis_laporan', 'lahir')
                ->whereYear('laporan.tgl_laporan', $tahunLaporan)
                ->whereMonth('laporan.tgl_laporan', $month)
                ->sum('jantan') ?: 0;
            
            $data[] = $produksi;
        }

        return [
            'labels' => $months,
            'datasets' => [
                [
                    'label' => 'Produksi Telur',
                    'data' => $data,
                    'borderColor' => '#FF9F40',
                    'backgroundColor' => '#FF9F4020',
                    'fill' => false,
                    'tension' => 0.4
                ]
            ],
            'maxY' => 1000,
            'note' => 'Data perubahan populasi mulai dicatat sejak Agustus 2025'
        ];
    }

    private function getChartDataSingleType($jenisTermak, $tahunLaporan, $months)
    {
        $data = [];
        
        // Get initial population
        $populasiAwal = DB::table('detail_bantuan')
            ->where('jenis_ternak', $jenisTermak)
            ->where('tahun_anggaran', $tahunLaporan)
            ->sum('total_populasi_awal') ?: 0;

        $currentPopulation = $populasiAwal;
        
        for ($month = 1; $month <= 12; $month++) {
            if ($month == 1) {
                $data[] = $currentPopulation;
            } else {
                // Get laporan data for this month
                $laporanData = DB::table('laporan')
                    ->join('detail_bantuan', 'laporan.id_detail_bantuan', '=', 'detail_bantuan.id_detail_bantuan')
                    ->where('detail_bantuan.jenis_ternak', $jenisTermak)
                    ->whereYear('laporan.tgl_laporan', $tahunLaporan)
                    ->whereMonth('laporan.tgl_laporan', $month)
                    ->selectRaw('
                        jenis_laporan,
                        SUM(jantan + betina) as total
                    ')
                    ->groupBy('jenis_laporan')
                    ->get()
                    ->keyBy('jenis_laporan');

                $lahir = $laporanData->get('lahir')->total ?? 0;
                $mati = $laporanData->get('mati')->total ?? 0;
                $hilang = $laporanData->get('hilang')->total ?? 0;
                $dijual = $laporanData->get('dijual')->total ?? 0;

                $currentPopulation = $currentPopulation + $lahir - $mati - $hilang - $dijual;
                $data[] = max(0, $currentPopulation);
            }
        }

        return [
            'labels' => $months,
            'datasets' => [
                [
                    'label' => ucfirst(str_replace('_', ' ', $jenisTermak)),
                    'data' => $data,
                    'borderColor' => '#36A2EB',
                    'backgroundColor' => '#36A2EB20',
                    'fill' => false,
                    'tension' => 0.4
                ]
            ],
            'maxY' => 200,
            'note' => 'Data perubahan populasi mulai dicatat sejak Agustus 2025'
        ];
    }

    private function getSummaryData()
    {
        return DB::table('detail_bantuan')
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
                'detail_bantuan.populasi_akhir_jantan',
                'detail_bantuan.populasi_akhir_betina',
                'detail_bantuan.total_populasi_akhir',
                'detail_bantuan.id_detail_bantuan'
            ])
            ->selectRaw('
                COALESCE(SUM(CASE WHEN laporan.jenis_laporan = "lahir" THEN laporan.jantan + laporan.betina END), 0) as total_lahir,
                COALESCE(SUM(CASE WHEN laporan.jenis_laporan = "mati" THEN laporan.jantan + laporan.betina END), 0) as total_mati,
                COALESCE(SUM(CASE WHEN laporan.jenis_laporan = "hilang" THEN laporan.jantan + laporan.betina END), 0) as total_hilang,
                COALESCE(SUM(CASE WHEN laporan.jenis_laporan = "dijual" THEN laporan.jantan + laporan.betina END), 0) as total_dijual,
                COALESCE(SUM(CASE WHEN laporan.jenis_laporan = "lahir" AND detail_bantuan.jenis_ternak = "unggas_petelur" THEN laporan.jantan END), 0) as produksi_telur
            ')
            ->groupBy([
                'kelompok.id_kelompok',
                'kelompok.nama_kelompok',
                'detail_bantuan.tahun_anggaran',
                'detail_bantuan.jenis_ternak',
                'detail_bantuan.populasi_awal_jantan',
                'detail_bantuan.populasi_awal_betina',
                'detail_bantuan.total_populasi_awal',
                'detail_bantuan.populasi_akhir_jantan',
                'detail_bantuan.populasi_akhir_betina',
                'detail_bantuan.total_populasi_akhir',
                'detail_bantuan.id_detail_bantuan'
            ])
            ->orderBy('kelompok.nama_kelompok')
            ->paginate(10);
    }
}