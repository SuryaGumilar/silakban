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
                'showWarning' => false
            ]);
        }

        // Get latest reports (max 10 with pagination)
        $laporanTerakhir = Laporan::where('id_detail_bantuan', $detailBantuan->id_detail_bantuan)
            ->with(['peternak.pengguna'])
            ->orderBy('tgl_laporan', 'desc')
            ->paginate(10);

        // Check if warning should be shown
        $showWarning = $this->shouldShowWarning($detailBantuan);
        
        return view('peternak.dashboard', compact('kelompok', 'detailBantuan', 'laporanTerakhir', 'showWarning'));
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