<?php
namespace App\Http\Controllers\Peternak;

use App\Http\Controllers\Controller;
use App\Models\DetailBantuan;
use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $pengguna = Auth::guard('pengguna')->user();
        $peternak = $pengguna->peternak;

        if (!$peternak) {
            return redirect()->back()->with('error', 'Anda belum terdaftar sebagai peternak.');
        }

        $kelompok = $peternak->kelompok;
        $detailBantuan = $kelompok->detailBantuan()->orderByDesc('tahun_anggaran')->first();

        if (!$detailBantuan) {
            return view('peternak.dashboard', [
                'kelompok' => $kelompok,
                'detailBantuan' => null,
                'laporan' => collect(),
                'showWarning' => false,
                'populasiJantan' => 0,
                'populasiBetina' => 0,
                'totalPopulasi' => 0
            ]);
        }

        $isUnggas = $detailBantuan->jenis_ternak === 'unggas_petelur';

        // Ambil laporan terbaru
        $laporanTerbaru = Laporan::where('id_detail_bantuan', $detailBantuan->id_detail_bantuan)
            ->with(['peternak.pengguna'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Ambil 1 baris laporan terbaru (untuk populasi)
        $laporanPopulasiTerbaru = Laporan::where('id_detail_bantuan', $detailBantuan->id_detail_bantuan)
            ->orderByDesc('created_at')
            ->first();

        if ($laporanPopulasiTerbaru) {
            // Populasi dari laporan terbaru
            $populasiJantan = $laporanPopulasiTerbaru->populasi_akhir_jantan;
            $populasiBetina = $laporanPopulasiTerbaru->populasi_akhir_betina;
            $totalPopulasi = $laporanPopulasiTerbaru->total_populasi_akhir;
        } else {
            // Jika belum ada laporan, pakai populasi awal dari detail bantuan
            $populasiJantan = $detailBantuan->populasi_awal_jantan;
            $populasiBetina = $detailBantuan->populasi_awal_betina;
            $totalPopulasi = $detailBantuan->total_populasi_awal;
        }

        $showWarning = $this->shouldShowWarning($detailBantuan);

        return view('peternak.dashboard', compact(
            'kelompok',
            'isUnggas',
            'detailBantuan',
            'laporanTerbaru',
            'showWarning',
            'populasiJantan',
            'populasiBetina',
            'totalPopulasi'
        ));
    }

    private function shouldShowWarning($detailBantuan)
    {
        $today = Carbon::today();
        $currentMonth = $today->month;
        $currentDay = $today->day;
        
        // Show warning 7 days before the 1st of each month (25th-31st of previous month)
        if ($currentDay >= 25) {
            return true;
        }
        
        // Hide warning if user has reported between 1st-3rd of current month
        if ($currentDay >= 1 && $currentDay <= 3) {
            $pengguna = Auth::guard('pengguna')->user();
            
            $hasReported = Laporan::where('id_detail_bantuan', $detailBantuan->id_detail_bantuan)
                ->where('id_pengguna', $pengguna->id_pengguna)
                ->whereMonth('tgl_laporan', $currentMonth)
                ->whereYear('tgl_laporan', $today->year)
                ->exists();
                
            return !$hasReported;
        }
        
        return false;
    }
}