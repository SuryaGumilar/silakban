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
        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Oct', 'Nov', 'Des'];
        $data = [];

        if ($jenisTernak === 'semua') {
            $jenisArray = ['sapi', 'sapi_perah', 'kerbau', 'domba', 'kambing', 'unggas_petelur'];
            foreach ($jenisArray as $jenis) {
                $data[$jenis] = $this->calculatePopulasiData($jenis, $tahun, $bulan);
            }
        } elseif ($jenisTernak === 'produksi_telur') {
            $data['produksi_telur'] = $this->calculateProduksiTelurData($tahun, $bulan);
        } else {
            $data[$jenisTernak] = $this->calculatePopulasiData($jenisTernak, $tahun, $bulan);
        }

        return [
            'labels' => $bulan,
            'datasets' => $data,
            'type' => $jenisTernak
        ];
    }

    private function calculatePopulasiData($jenisTernak, $tahun, $bulan)
    {
        $populasiData = array_fill(0, 12, 0);
        
        // Ambil populasi awal
        $populasiAwal = DetailBantuan::where('jenis_ternak', $jenisTernak)
            ->whereYear('tgl_ba_serah_terima', '<=', $tahun)
            ->sum('total_populasi_awal');
        
        $populasiData[0] = $populasiAwal;

        // Hitung perubahan bulanan
        for ($i = 1; $i <= 12; $i++) {
            $populasiData[$i-1] = $populasiData[$i-2] ?? $populasiAwal;
            
            $perubahanBulan = Laporan::join('detail_bantuan', 'laporan.id_detail_bantuan', '=', 'detail_bantuan.id_detail_bantuan')
                ->where('detail_bantuan.jenis_ternak', $jenisTernak)
                ->whereYear('laporan.tgl_laporan', $tahun)
                ->whereMonth('laporan.tgl_laporan', $i)
                ->selectRaw('jenis_laporan, SUM(jantan + betina) as total')
                ->groupBy('jenis_laporan')
                ->get();

            foreach ($perubahanBulan as $perubahan) {
                if ($perubahan->jenis_laporan === 'lahir' && $jenisTernak !== 'unggas_petelur') {
                    $populasiData[$i-1] += $perubahan->total;
                } elseif (in_array($perubahan->jenis_laporan, ['mati', 'hilang', 'dijual'])) {
                    $populasiData[$i-1] -= $perubahan->total;
                }
            }
        }

        return $populasiData;
    }

    private function calculateProduksiTelurData($tahun, $bulan)
    {
        $produksiData = array_fill(0, 12, 0);

        for ($i = 1; $i <= 12; $i++) {
            $produksi = Laporan::join('detail_bantuan', 'laporan.id_detail_bantuan', '=', 'detail_bantuan.id_detail_bantuan')
                ->where('detail_bantuan.jenis_ternak', 'unggas_petelur')
                ->where('laporan.jenis_laporan', 'lahir')
                ->whereYear('laporan.tgl_laporan', $tahun)
                ->whereMonth('laporan.tgl_laporan', $i)
                ->sum('jantan');

            $produksiData[$i-1] = $produksi;
        }

        return $produksiData;
    }

    private function getLaporanData($kelompok, $periode)
    {
        $query = Laporan::with(['detailBantuan.kelompok', 'peternak.pengguna', 'petugasValidasi'])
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

        return $query->orderBy('laporan.tgl_laporan', 'desc')->paginate(10);
    }
}