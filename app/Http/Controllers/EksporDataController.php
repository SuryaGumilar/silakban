<?php

namespace App\Http\Controllers;

use App\Models\Kelompok;
use App\Models\DetailBantuan;
use App\Models\Laporan;
use App\Models\Pengguna;
use App\Models\AnggotaKelompok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Barryvdh\DomPDF\Facade\Pdf;

class EksporDataController extends Controller
{
    public function index()
    {
        return view('ekspor.index');
    }

    public function getYears()
    {
        $years = DetailBantuan::select('tahun_anggaran')
            ->distinct()
            ->orderBy('tahun_anggaran', 'desc')
            ->pluck('tahun_anggaran');
        
        return response()->json($years);
    }

    public function eksporKelompok(Request $request)
    {
        $tahun = $request->tahun_anggaran;
        $format = $request->format;

        // Get max anggota count
        $maxAnggota = AnggotaKelompok::select('id_kelompok')
            ->groupBy('id_kelompok')
            ->selectRaw('COUNT(*) as count')
            ->orderBy('count', 'desc')
            ->first()->count ?? 0;

        $data = Kelompok::with(['detailBantuan' => function($q) use ($tahun) {
                $q->where('tahun_anggaran', $tahun);
            }, 'anggotaKelompok'])
            ->whereHas('detailBantuan', function($q) use ($tahun) {
                $q->where('tahun_anggaran', $tahun);
            })
            ->get();

        if ($format === 'pdf') {
            return $this->eksporKelompokPdf($data, $maxAnggota, $tahun);
        } else {
            return $this->eksporKelompokXlsx($data, $maxAnggota, $tahun);
        }
    }

    public function eksporRekapSemua(Request $request)
    {
        $tahun = $request->tahun_anggaran;
        $format = $request->format;

        $data = $this->getRekapData($tahun);

        if ($format === 'pdf') {
            return $this->eksporRekapSemuaPdf($data, $tahun);
        } else {
            return $this->eksporRekapSemuaXlsx($data, $tahun);
        }
    }

    public function eksporRekapPerKelompok(Request $request)
    {
        $tahun = $request->tahun_anggaran;
        $format = $request->format;

        $data = $this->getRekapPerKelompokData($tahun);

        if ($format === 'pdf') {
            return $this->eksporRekapPerKelompokPdf($data, $tahun);
        } else {
            return $this->eksporRekapPerKelompokXlsx($data, $tahun);
        }
    }

    public function eksporAkun(Request $request)
    {
        $format = $request->format;

        $data = Pengguna::with(['peternak.kelompok'])->get();

        if ($format === 'pdf') {
            return $this->eksporAkunPdf($data);
        } else {
            return $this->eksporAkunXlsx($data);
        }
    }

    private function getRekapData($tahun)
    {
        return DetailBantuan::with(['kelompok', 'laporan'])
            ->where('tahun_anggaran', $tahun)
            ->get()
            ->map(function($detail) {
                $laporanStats = $detail->laporan->groupBy('jenis_laporan')->map->count();
                
                return [
                    'nama_kelompok' => $detail->kelompok->nama_kelompok,
                    'tahun_anggaran' => $detail->tahun_anggaran,
                    'jenis_ternak' => $detail->jenis_ternak,
                    'populasi_awal_total' => $detail->total_populasi_awal,
                    'populasi_awal_jantan' => $detail->populasi_awal_jantan,
                    'populasi_awal_betina' => $detail->populasi_awal_betina,
                    'populasi_akhir_total' => $detail->total_populasi_akhir,
                    'populasi_akhir_jantan' => $detail->populasi_akhir_jantan,
                    'populasi_akhir_betina' => $detail->populasi_akhir_betina,
                    'lahir' => $laporanStats['lahir'] ?? 0,
                    'mati' => $laporanStats['mati'] ?? 0,
                    'hilang' => $laporanStats['hilang'] ?? 0,
                    'dijual' => $laporanStats['dijual'] ?? 0,
                ];
            });
    }

    private function getRekapPerKelompokData($tahun)
    {
        return DetailBantuan::with(['kelompok', 'laporan.peternak.pengguna', 'laporan.pengguna'])
            ->where('tahun_anggaran', $tahun)
            ->get()
            ->groupBy('id_kelompok')
            ->map(function($details, $kelompokId) {
                $kelompok = $details->first()->kelompok;
                $allLaporan = $details->flatMap->laporan;
                
                return [
                    'kelompok' => $kelompok,
                    'details' => $details,
                    'laporan' => $allLaporan->sortBy('tgl_laporan')
                ];
            });
    }

    // PDF Export Methods
    private function eksporKelompokPdf($data, $maxAnggota, $tahun)
    {
        $pdf = Pdf::loadView('ekspor.pdf.kelompok', compact('data', 'maxAnggota', 'tahun'))
            ->setPaper('A3', 'landscape');
        
        return $pdf->download('ekspor-kelompok-' . $tahun . '.pdf');
    }

    private function eksporRekapSemuaPdf($data, $tahun)
    {
        $pdf = Pdf::loadView('ekspor.pdf.rekap-semua', compact('data', 'tahun'))
            ->setPaper('A3', 'landscape');
        
        return $pdf->download('ekspor-rekap-semua-' . $tahun . '.pdf');
    }

    private function eksporRekapPerKelompokPdf($data, $tahun)
    {
        $pdf = Pdf::loadView('ekspor.pdf.rekap-per-kelompok', compact('data', 'tahun'))
            ->setPaper('A3', 'landscape');
        
        return $pdf->download('ekspor-rekap-per-kelompok-' . $tahun . '.pdf');
    }

    private function eksporAkunPdf($data)
    {
        $pdf = Pdf::loadView('ekspor.pdf.akun', compact('data'))
            ->setPaper('A3', 'landscape');
        
        return $pdf->download('ekspor-akun.pdf');
    }

    // XLSX Export Methods
    private function eksporKelompokXlsx($data, $maxAnggota, $tahun)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Header
        $sheet->setCellValue('A1', 'Data diunduh pada: ' . now()->format('d/m/Y H:i:s'));
        
        // Column headers
        $headers = ['No', 'Nama Kelompok', 'Alamat', 'Desa', 'Kecamatan', 'SK Pembentukan', 'Tgl Pembentukan', 'Tahun Anggaran'];
        $detailHeaders = ['Sumber Dana', 'Nomor Proposal', 'Tgl Proposal', 'NPHD', 'Nomor NPHD', 'Nomor BA', 'Tgl BA', 'Jenis Ternak', 'Pop Awal Jantan', 'Pop Awal Betina', 'Total Pop Awal', 'Pop Akhir Jantan', 'Pop Akhir Betina', 'Total Pop Akhir'];
        
        for ($i = 1; $i <= $maxAnggota; $i++) {
            $headers[] = "Anggota Kelompok $i";
        }
        
        $allHeaders = array_merge($headers, $detailHeaders);
        
        $col = 'A';
        foreach ($allHeaders as $header) {
            $sheet->setCellValue($col . '3', $header);
            $col++;
        }
        
        // Data
        $row = 4;
        foreach ($data as $index => $kelompok) {
            $col = 'A';
            $sheet->setCellValue($col++ . $row, $index + 1);
            $sheet->setCellValue($col++ . $row, $kelompok->nama_kelompok);
            $sheet->setCellValue($col++ . $row, $kelompok->alamat);
            $sheet->setCellValue($col++ . $row, $kelompok->desa);
            $sheet->setCellValue($col++ . $row, $kelompok->kecamatan);
            $sheet->setCellValue($col++ . $row, $kelompok->sk_pembentukan);
            $sheet->setCellValue($col++ . $row, $kelompok->tgl_pembentukan);
            
            $detail = $kelompok->detailBantuan->first();
            if ($detail) {
                $sheet->setCellValue($col++ . $row, $detail->tahun_anggaran);
            } else {
                $col++;
            }
            
            // Anggota
            foreach ($kelompok->anggotaKelompok as $anggota) {
                $sheet->setCellValue($col++ . $row, $anggota->nama_anggota);
            }
            
            // Skip empty anggota columns
            for ($i = count($kelompok->anggotaKelompok); $i < $maxAnggota; $i++) {
                $col++;
            }
            
            // Detail bantuan
            if ($detail) {
                $sheet->setCellValue($col++ . $row, $detail->sumber_dana);
                $sheet->setCellValue($col++ . $row, $detail->nomor_proposal);
                $sheet->setCellValue($col++ . $row, $detail->tgl_proposal);
                $sheet->setCellValue($col++ . $row, $detail->nphd);
                $sheet->setCellValue($col++ . $row, $detail->nomor_nphd);
                $sheet->setCellValue($col++ . $row, $detail->nomor_ba_serah_terima);
                $sheet->setCellValue($col++ . $row, $detail->tgl_ba_serah_terima);
                $sheet->setCellValue($col++ . $row, $detail->jenis_ternak);
                $sheet->setCellValue($col++ . $row, $detail->populasi_awal_jantan);
                $sheet->setCellValue($col++ . $row, $detail->populasi_awal_betina);
                $sheet->setCellValue($col++ . $row, $detail->total_populasi_awal);
                $sheet->setCellValue($col++ . $row, $detail->populasi_akhir_jantan);
                $sheet->setCellValue($col++ . $row, $detail->populasi_akhir_betina);
                $sheet->setCellValue($col++ . $row, $detail->total_populasi_akhir);
            }
            
            $row++;
        }
        
        $writer = new Xlsx($spreadsheet);
        $filename = 'ekspor-kelompok-' . $tahun . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    private function eksporRekapSemuaXlsx($data, $tahun)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $sheet->setCellValue('A1', 'Data diunduh pada: ' . now()->format('d/m/Y H:i:s'));
        
        $headers = ['No', 'Nama Kelompok', 'Tahun Anggaran', 'Jenis Ternak', 'Total Pop Awal', 'J/B Pop Awal', 'Lahir/Produksi', 'Mati', 'Hilang', 'Dijual', 'Total Pop Akhir', 'J/B Pop Akhir'];
        
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '3', $header);
            $col++;
        }
        
        $row = 4;
        foreach ($data as $index => $item) {
            $col = 'A';
            $sheet->setCellValue($col++ . $row, $index + 1);
            $sheet->setCellValue($col++ . $row, $item['nama_kelompok']);
            $sheet->setCellValue($col++ . $row, $item['tahun_anggaran']);
            $sheet->setCellValue($col++ . $row, ucfirst(str_replace('_', ' ', $item['jenis_ternak'])));
            $sheet->setCellValue($col++ . $row, $item['populasi_awal_total']);
            
            if ($item['jenis_ternak'] === 'unggas_petelur') {
                $sheet->setCellValue($col++ . $row, '-');
            } else {
                $sheet->setCellValue($col++ . $row, $item['populasi_awal_jantan'] . '/' . $item['populasi_awal_betina']);
            }
            
            $sheet->setCellValue($col++ . $row, $item['lahir']);
            $sheet->setCellValue($col++ . $row, $item['mati']);
            $sheet->setCellValue($col++ . $row, $item['hilang']);
            $sheet->setCellValue($col++ . $row, $item['dijual']);
            $sheet->setCellValue($col++ . $row, $item['populasi_akhir_total']);
            
            if ($item['jenis_ternak'] === 'unggas_petelur') {
                $sheet->setCellValue($col++ . $row, 'Produksi: ' . $item['populasi_akhir_jantan']);
            } else {
                $sheet->setCellValue($col++ . $row, $item['populasi_akhir_jantan'] . '/' . $item['populasi_akhir_betina']);
            }
            
            $row++;
        }
        
        $writer = new Xlsx($spreadsheet);
        $filename = 'ekspor-rekap-semua-' . $tahun . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    private function eksporRekapPerKelompokXlsx($data, $tahun)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $sheet->setCellValue('A1', 'Data diunduh pada: ' . now()->format('d/m/Y H:i:s'));
        
        $row = 3;
        foreach ($data as $kelompokData) {
            $kelompok = $kelompokData['kelompok'];
            $detail = $kelompokData['details']->first();
            
            // Header kelompok
            $sheet->setCellValue('A' . $row, 'Kelompok: ' . $kelompok->nama_kelompok);
            $sheet->setCellValue('D' . $row, 'Tahun: ' . $detail->tahun_anggaran);
            $sheet->setCellValue('F' . $row, 'Jenis Ternak: ' . ucfirst(str_replace('_', ' ', $detail->jenis_ternak)));
            $row += 2;
            
            // Headers laporan
            $headers = ['Tgl Laporan', 'Tgl Kejadian', 'Jenis', 'Jumlah', 'Populasi Saat Ini', 'Pelapor', 'Keterangan', 'Divalidasi Oleh', 'Catatan'];
            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . $row, $header);
                $col++;
            }
            $row++;
            
            // Data laporan
            foreach ($kelompokData['laporan'] as $laporan) {
                $col = 'A';
                $sheet->setCellValue($col++ . $row, $laporan->tgl_laporan);
                $sheet->setCellValue($col++ . $row, $laporan->tgl_kejadian);
                
                $jenisLaporan = $laporan->jenis_laporan;
                if ($detail->jenis_ternak === 'unggas_petelur' && $jenisLaporan === 'lahir') {
                    $jenisLaporan = 'produksi_telur';
                }
                $sheet->setCellValue($col++ . $row, ucfirst($jenisLaporan));
                
                $jumlah = $laporan->jantan + $laporan->betina;
                $sheet->setCellValue($col++ . $row, $jumlah);
                
                // Populasi saat ini calculation
                $populasiSaatIni = $detail->total_populasi_akhir;
                $sheet->setCellValue($col++ . $row, $populasiSaatIni);
                
                $sheet->setCellValue($col++ . $row, $laporan->peternak->pengguna->nama ?? '');
                $sheet->setCellValue($col++ . $row, $laporan->keterangan);
                $sheet->setCellValue($col++ . $row, $laporan->pengguna->nama ?? '');
                $sheet->setCellValue($col++ . $row, $laporan->catatan_petugas);
                
                $row++;
            }
            
            $row += 2; // Space between groups
        }
        
        $writer = new Xlsx($spreadsheet);
        $filename = 'ekspor-rekap-per-kelompok-' . $tahun . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    private function eksporAkunXlsx($data)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $sheet->setCellValue('A1', 'Data diunduh pada: ' . now()->format('d/m/Y H:i:s'));
        
        $headers = ['No', 'Nama', 'Tgl Lahir', 'Username', 'Role', 'Nama Kelompok', 'Jabatan'];
        
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '3', $header);
            $col++;
        }
        
        $row = 4;
        foreach ($data as $index => $pengguna) {
            $col = 'A';
            $sheet->setCellValue($col++ . $row, $index + 1);
            $sheet->setCellValue($col++ . $row, $pengguna->nama);
            $sheet->setCellValue($col++ . $row, $pengguna->tgl_lahir);
            $sheet->setCellValue($col++ . $row, $pengguna->username);
            $sheet->setCellValue($col++ . $row, ucfirst($pengguna->role));
            
            if ($pengguna->peternak && $pengguna->peternak->kelompok) {
                $sheet->setCellValue($col++ . $row, $pengguna->peternak->kelompok->nama_kelompok);
                $sheet->setCellValue($col++ . $row, ucfirst($pengguna->peternak->jabatan));
            } else {
                $sheet->setCellValue($col++ . $row, '-');
                $sheet->setCellValue($col++ . $row, '-');
            }
            
            $row++;
        }
        
        $writer = new Xlsx($spreadsheet);
        $filename = 'ekspor-akun.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }
}