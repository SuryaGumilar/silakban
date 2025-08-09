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
use Carbon\Carbon;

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

        $data = Kelompok::with([
            'detailBantuan' => function($q) use ($tahun) {
                $q->where('tahun_anggaran', $tahun)
                ->with(['laporan' => function($q) {
                    $q->latest('created_at')->limit(1);
                }]);
            },
            'anggotaKelompok',
            'peternak' => function($q) {
                $q->whereIn('jabatan', ['ketua', 'sekretaris', 'bendahara'])
                    ->with('pengguna:id_pengguna,nama');
            }
        ])
        ->whereHas('detailBantuan', function($q) use ($tahun) {
            $q->where('tahun_anggaran', $tahun);
        })
        ->get();

        $data = $data->map(function ($kelompok) {
            $kelompok->ketua = optional($kelompok->peternak->firstWhere('jabatan', 'ketua'))->pengguna->nama ?? '-';
            $kelompok->sekretaris = optional($kelompok->peternak->firstWhere('jabatan', 'sekretaris'))->pengguna->nama ?? '-';
            $kelompok->bendahara = optional($kelompok->peternak->firstWhere('jabatan', 'bendahara'))->pengguna->nama ?? '-';
            
            $detail = $kelompok->detailBantuan->first();
            $laporanTerbaru = $detail?->laporan->first();

            if ($detail) {
                if ($detail->jenis_ternak === 'unggas_petelur') {
                    $kelompok->pop_akhir_j = '-';
                    $kelompok->pop_akhir_b = $laporanTerbaru ? $laporanTerbaru->populasi_akhir_betina : $detail->populasi_awal_betina;
                    $kelompok->total_akhir = $kelompok->pop_akhir_b;
                    $kelompok->prod_telur  = $laporanTerbaru ? $laporanTerbaru->populasi_akhir_jantan : '-';
                } else {
                    $kelompok->pop_akhir_j = $laporanTerbaru ? $laporanTerbaru->populasi_akhir_jantan : $detail->populasi_awal_jantan;
                    $kelompok->pop_akhir_b = $laporanTerbaru ? $laporanTerbaru->populasi_akhir_betina : $detail->populasi_awal_betina;
                    $kelompok->total_akhir = $laporanTerbaru ? $laporanTerbaru->total_populasi_akhir : $detail->total_populasi_awal;
                    $kelompok->prod_telur  = '-';
                }
            } else {
                $kelompok->pop_akhir_j = '-';
                $kelompok->pop_akhir_b = '-';
                $kelompok->total_akhir = '-';
                $kelompok->prod_telur  = '-';
            }

            return $kelompok;
        });

        if ($format === 'pdf') {
            return $this->eksporKelompokPdf($data, $tahun);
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

        $data = Pengguna::with(['peternak.kelompok'])
        ->get()
        ->map(function ($item) {
            if ($item->tgl_lahir) {
                $item->tgl_lahir = Carbon::parse($item->tgl_lahir)->format('Y-m-d');
            }
            return $item;
        });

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
                // Hitung total untuk setiap jenis_laporan
                $laporanTotals = $detail->laporan->groupBy('jenis_laporan')->map(function($group) {
                    return $group->sum(function($laporan) {
                        return $laporan->jantan + $laporan->betina;
                    });
                });
                
                // Ambil laporan terbaru berdasarkan created_at
                $laporanTerbaru = $detail->laporan->sortByDesc('created_at')->first();
                
                // Tentukan nilai berdasarkan jenis_ternak dan ketersediaan laporan
                if ($detail->jenis_ternak === 'unggas_petelur') {
                    if ($laporanTerbaru) {
                        // Ada laporan
                        $popAkhirJ = null; // atau 0, sesuai kebutuhan
                        $popAkhirB = $laporanTerbaru->populasi_akhir_betina;
                        $totalAkhir = $laporanTerbaru->populasi_akhir_betina;
                        $prodTelur = $laporanTerbaru->populasi_akhir_jantan;
                    } else {
                        // Belum ada laporan
                        $popAkhirJ = null; // atau 0, sesuai kebutuhan
                        $popAkhirB = $detail->populasi_awal_betina;
                        $totalAkhir = $detail->populasi_awal_betina;
                        $prodTelur = null; // atau 0, sesuai kebutuhan
                    }
                } else {
                    // Jenis ternak BUKAN unggas_petelur
                    if ($laporanTerbaru) {
                        // Ada laporan
                        $popAkhirJ = $laporanTerbaru->populasi_akhir_jantan;
                        $popAkhirB = $laporanTerbaru->populasi_akhir_betina;
                        $totalAkhir = $laporanTerbaru->total_populasi_akhir;
                        $prodTelur = null; // atau 0, sesuai kebutuhan
                    } else {
                        // Belum ada laporan
                        $popAkhirJ = $detail->populasi_awal_jantan;
                        $popAkhirB = $detail->populasi_awal_betina;
                        $totalAkhir = $detail->total_populasi_awal;
                        $prodTelur = null; // atau 0, sesuai kebutuhan
                    }
                }
                
                return [
                    'nama_kelompok' => $detail->kelompok->nama_kelompok,
                    'alamat' => $detail->kelompok->alamat,
                    'tahun_anggaran' => $detail->tahun_anggaran,
                    'jenis_ternak' => $detail->jenis_ternak,
                    'total_populasi_awal' => $detail->total_populasi_awal,
                    'populasi_awal_jantan' => $detail->populasi_awal_jantan,
                    'populasi_awal_betina' => $detail->populasi_awal_betina,
                    
                    // Data perkembangan (total dari masing-masing jenis_laporan)
                    'lahir' => $laporanTotals['lahir'] ?? 0,
                    'mati' => $laporanTotals['mati'] ?? 0,
                    'hilang' => $laporanTotals['hilang'] ?? 0,
                    'dijual' => $laporanTotals['dijual'] ?? 0,
                    
                    // Data kondisi akhir berdasarkan logika yang diminta
                    'populasi_akhir_jantan' => $popAkhirJ,
                    'populasi_akhir_betina' => $popAkhirB,
                    'total_populasi_akhir' => $totalAkhir,
                    'produksi_telur' => $prodTelur,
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
                    'laporan' => $allLaporan->sortByDesc('created_at')
                ];
            });
    }

    // PDF Export Methods
    private function eksporKelompokPdf($data, $tahun)
    {
        $pdf = Pdf::setOption('isHtml5ParserEnabled', true)
            ->setPaper('A3', 'landscape')
            ->loadView('ekspor.pdf.kelompok', compact('data', 'tahun'));
        
        return $pdf->download('kelompok-anggaran' . $tahun . '_' . date('d-m-Y_H-i-s') . '.pdf');
    }

    private function eksporRekapSemuaPdf($data, $tahun)
    {
        $pdf = Pdf::setOption('isHtml5ParserEnabled', true)
            ->setPaper('A3', 'landscape')
            ->loadView('ekspor.pdf.rekap-semua', compact('data', 'tahun'));
            
        return $pdf->download('rekap-semua-kelompok' . $tahun . '_' . date('d-m-Y_H-i-s') . '.pdf');
    }

    private function eksporRekapPerKelompokPdf($data, $tahun)
    {
        $pdf = Pdf::setOption('isHtml5ParserEnabled', true)
            ->setPaper('A3', 'landscape')
            ->loadView('ekspor.pdf.rekap-per-kelompok', compact('data', 'tahun'));
            
        
        return $pdf->download('laporan-per-kelompok-' . $tahun . '_' . date('d-m-Y_H-i-s') . '.pdf');
    }

    private function eksporAkunPdf($data)
    {
        $pdf = Pdf::setOption('isHtml5ParserEnabled', true)
            ->setPaper('A3', 'landscape')
            ->loadView('ekspor.pdf.akun', compact('data'));
            
        return $pdf->download('ekspor-akun' . '_' . date('d-m-Y_H-i-s') . '.pdf');
    }

    // XLSX Export Methods
    // helper:
    private function getColumnLetter($columnIndex) {
        $letter = '';
        while ($columnIndex > 0) {
            $columnIndex--;
            $letter = chr(65 + ($columnIndex % 26)) . $letter;
            $columnIndex = intval($columnIndex / 26);
        }
        return $letter;
    }
    
    private function eksporKelompokXlsx($data, $maxAnggota, $tahun)
{
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    
    // Info download pada baris 1
    $sheet->setCellValue('A1', 'Data diunduh pada: ' . now()->format('d/m/Y H:i:s'));
    
    // Header/Title pada baris 2
    $sheet->setCellValue('A2', 'DATA KELOMPOK PETERNAK - TAHUN ANGGARAN ' . $tahun);
    $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
    $sheet->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    
    // Calculate total columns for merge (10 basic + maxAnggota + 15 detail)
    $totalCols = 10 + $maxAnggota + 15;
    $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalCols);
    $sheet->mergeCells('A2:' . $lastCol . '2');
    
    // Header tabel baris pertama (baris 4)
    $colIndex = 1;
    
    // Basic headers dengan rowspan="2"
    $basicHeaders = [
        'No', 'Nama Kelompok', 'Alamat', 'Desa', 'Kecamatan', 
        'SK Pembentukan', 'Tgl Pembentukan', 'Ketua', 'Sekretaris', 'Bendahara'
    ];
    
    foreach ($basicHeaders as $header) {
        $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
        $sheet->setCellValue($colLetter . '4', $header);
        $sheet->mergeCells($colLetter . '4:' . $colLetter . '5'); // rowspan="2"
        $colIndex++;
    }
    
    // Anggota headers dengan rowspan="2" (fleksibel menggunakan maxAnggota)
    for ($i = 1; $i <= $maxAnggota; $i++) {
        $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
        $sheet->setCellValue($colLetter . '4', "Anggota Kelompok $i");
        $sheet->mergeCells($colLetter . '4:' . $colLetter . '5'); // rowspan="2"
        $colIndex++;
    }
    
    // Detail Bantuan header dengan colspan="15"
    $detailStartCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
    $detailEndCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 14); // +14 untuk 15 kolom
    $sheet->setCellValue($detailStartCol . '4', 'Detail Bantuan');
    $sheet->mergeCells($detailStartCol . '4:' . $detailEndCol . '4'); // colspan="15"
    
    // Detail sub-headers (baris 5)
    $detailHeaders = [
        'Sumber Dana', 'No Proposal', 'Tgl Proposal', 'NPHD', 'No NPHD',
        'No BA', 'Tgl BA', 'Jenis Ternak', 'Pop Awal J', 'Pop Awal B',
        'Total Awal', 'Pop Akhir J', 'Pop Akhir B', 'Total Akhir', 'Prod Telur'
    ];
    
    foreach ($detailHeaders as $header) {
        $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
        $sheet->setCellValue($colLetter . '5', $header);
        $colIndex++;
    }
    
    // Style untuk header tabel
    $headerRange = 'A4:' . $lastCol . '5';
    $sheet->getStyle($headerRange)->getFont()->setBold(true);
    $sheet->getStyle($headerRange)->getFill()
          ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
          ->getStartColor()->setARGB('FFF0F0F0');
    $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle($headerRange)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    
    // Data mulai dari baris 6
    $row = 6;
    foreach ($data as $index => $kelompok) {
        $colIndex = 1;
        
        // Basic info
        $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $index + 1); // No
        $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $kelompok->nama_kelompok);
        $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $kelompok->alamat);
        $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $kelompok->desa);
        $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $kelompok->kecamatan);
        $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $kelompok->sk_pembentukan);
        $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $kelompok->tgl_pembentukan);
        $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $kelompok->ketua);
        $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $kelompok->sekretaris);
        $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $kelompok->bendahara);
        
        // Anggota kelompok (SEMUA anggota, tidak dibatasi - fleksibel menggunakan maxAnggota)
        foreach ($kelompok->anggotaKelompok as $anggota) {
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $anggota->nama_anggota);
        }
        
        // Fill empty anggota columns jika kurang dari maxAnggota
        for ($i = count($kelompok->anggotaKelompok); $i < $maxAnggota; $i++) {
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, '');
        }
        
        // Detail bantuan
        $detail = $kelompok->detailBantuan->first();
        if ($detail) {
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $detail->sumber_dana);
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $detail->nomor_proposal);
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $detail->tgl_proposal);
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $detail->nphd);
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $detail->nomor_nphd);
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $detail->nomor_ba_serah_terima);
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $detail->tgl_ba_serah_terima);
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, ucfirst(str_replace('_', ' ', $detail->jenis_ternak)));
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $detail->populasi_awal_jantan);
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $detail->populasi_awal_betina);
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $detail->total_populasi_awal);
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $kelompok->pop_akhir_j);
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $kelompok->pop_akhir_b);
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $kelompok->total_akhir);
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, $kelompok->prod_telur);
        } else {
            // Fill empty detail bantuan columns (15 columns)
            for ($i = 0; $i < 15; $i++) {
                $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex++) . $row, '');
            }
        }
        
        // Style untuk data rows
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        
        // Center alignment untuk nomor
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        
        // Left alignment untuk data lainnya (sesuai CSS text-align: left)
        $sheet->getStyle('B' . $row . ':' . $lastCol . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
        
        $row++;
    }
    
    // Auto size columns untuk readability
    for ($i = 1; $i <= $totalCols; $i++) {
        $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
        $sheet->getColumnDimension($colLetter)->setAutoSize(true);
    }
    
    // Set minimum width untuk kolom tertentu
    $sheet->getColumnDimension('B')->setWidth(20); // Nama Kelompok
    $sheet->getColumnDimension('C')->setWidth(25); // Alamat
    
    $writer = new Xlsx($spreadsheet);
    $filename = 'kelompok-anggaran-' . $tahun . '_' . date('d-m-Y_H-i-s') . '.xlsx';
    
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
        
        // Info download pada baris 1
        $sheet->setCellValue('A1', 'Data diunduh pada: ' . now()->format('d/m/Y H:i:s'));
        
        // Header/Title pada baris 2
        $sheet->setCellValue('A2', 'REKAP LAPORAN SEMUA KELOMPOK - TAHUN ANGGARAN ' . $tahun);
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->mergeCells('A2:O2'); // Merge untuk center title (sampai kolom O)
        
        // Header tabel baris pertama (baris 4)
        $sheet->setCellValue('A4', 'No');
        $sheet->setCellValue('B4', 'Nama Kelompok');
        $sheet->setCellValue('C4', 'Alamat');
        $sheet->setCellValue('D4', 'Jenis Ternak');
        $sheet->setCellValue('E4', 'Populasi Awal');
        $sheet->setCellValue('H4', 'Angka Perkembangan Populasi');
        $sheet->setCellValue('L4', 'Populasi Saat Ini');
        $sheet->setCellValue('O4', 'Total Produksi Telur');
        
        // Merge cells untuk rowspan="2"
        $sheet->mergeCells('A4:A5'); // No
        $sheet->mergeCells('B4:B5'); // Nama Kelompok
        $sheet->mergeCells('C4:C5'); // Alamat
        $sheet->mergeCells('D4:D5'); // Jenis Ternak
        $sheet->mergeCells('O4:O5'); // Total Produksi Telur
        
        // Merge cells untuk colspan
        $sheet->mergeCells('E4:G4'); // Populasi Awal (3 columns)
        $sheet->mergeCells('H4:K4'); // Angka Perkembangan Populasi (4 columns)
        $sheet->mergeCells('L4:N4'); // Populasi Saat Ini (3 columns)
        
        // Header tabel baris kedua (baris 5)
        $sheet->setCellValue('E5', 'Jantan');
        $sheet->setCellValue('F5', 'Betina');
        $sheet->setCellValue('G5', 'Total');
        $sheet->setCellValue('H5', 'Lahir');
        $sheet->setCellValue('I5', 'Mati');
        $sheet->setCellValue('J5', 'Hilang');
        $sheet->setCellValue('K5', 'Dijual');
        $sheet->setCellValue('L5', 'Jantan');
        $sheet->setCellValue('M5', 'Betina');
        $sheet->setCellValue('N5', 'Total');
        
        // Style untuk header tabel
        $headerRange = 'A4:O5';
        $sheet->getStyle($headerRange)->getFont()->setBold(true);
        $sheet->getStyle($headerRange)->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFF0F0F0');
        $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($headerRange)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        
        // Data mulai dari baris 6
        $row = 6;
        foreach ($data as $index => $item) {
            $sheet->setCellValue('A' . $row, $index + 1); // No
            $sheet->setCellValue('B' . $row, $item['nama_kelompok']); // Nama Kelompok
            $sheet->setCellValue('C' . $row, $item['alamat']); // Alamat
            $sheet->setCellValue('D' . $row, ucfirst(str_replace('_', ' ', $item['jenis_ternak']))); // Jenis Ternak
            
            // Populasi Awal - Jantan
            if ($item['jenis_ternak'] === 'unggas_petelur') {
                $sheet->setCellValue('E' . $row, '-');
            } else {
                $sheet->setCellValue('E' . $row, $item['populasi_awal_jantan']);
            }
            
            $sheet->setCellValue('F' . $row, $item['populasi_awal_betina']); // Populasi Awal - Betina
            $sheet->setCellValue('G' . $row, $item['total_populasi_awal']); // Populasi Awal - Total
            
            // Angka Perkembangan Populasi - Lahir
            if ($item['jenis_ternak'] === 'unggas_petelur') {
                $sheet->setCellValue('H' . $row, '-');
            } else {
                $sheet->setCellValue('H' . $row, $item['lahir']);
            }
            
            $sheet->setCellValue('I' . $row, $item['mati']); // Mati
            $sheet->setCellValue('J' . $row, $item['hilang']); // Hilang
            $sheet->setCellValue('K' . $row, $item['dijual']); // Dijual
            
            // Populasi Saat Ini - Jantan
            if ($item['jenis_ternak'] === 'unggas_petelur') {
                $sheet->setCellValue('L' . $row, '-');
            } else {
                $sheet->setCellValue('L' . $row, $item['populasi_akhir_jantan']);
            }
            
            $sheet->setCellValue('M' . $row, $item['populasi_akhir_betina']); // Populasi Saat Ini - Betina
            $sheet->setCellValue('N' . $row, $item['total_populasi_akhir']); // Populasi Saat Ini - Total
            
            // Total Produksi Telur
            if ($item['jenis_ternak'] === 'unggas_petelur') {
                $sheet->setCellValue('O' . $row, $item['produksi_telur']);
            } else {
                $sheet->setCellValue('O' . $row, '-');
            }
            
            // Style untuk data rows
            $sheet->getStyle('A' . $row . ':O' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            
            // Center alignment untuk nomor dan data numerik
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // No
            $sheet->getStyle('D' . $row . ':O' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // Data numerik dan jenis ternak
            
            // Left alignment untuk nama kelompok dan alamat (sesuai class .text-left di HTML)
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT); // Nama Kelompok
            $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT); // Alamat
            
            $row++;
        }
        
        // Auto size columns untuk readability
        foreach (range('A', 'O') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Set minimum width untuk kolom tertentu
        $sheet->getColumnDimension('B')->setWidth(25); // Nama Kelompok
        $sheet->getColumnDimension('C')->setWidth(30); // Alamat
        $sheet->getColumnDimension('D')->setWidth(15); // Jenis Ternak
        
        $writer = new Xlsx($spreadsheet);
        $filename = 'rekap-laporan-semua-' . $tahun . '_' . date('d-m-Y_H-i-s') . '.xlsx';
        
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
        $sheet->setCellValue('A2', 'REKAP LAPORAN PER KELOMPOK - TAHUN ANGGARAN ' . $tahun);
        
        // Style untuk header
        $sheet->getStyle('A2')->getFont()->setBold(true);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        
        $row = 4;
        
        foreach ($data as $kelompokData) {
            $kelompok = $kelompokData['kelompok'];
            $detail = $kelompokData['details']->first();
            
            // Header informasi kelompok
            $populasiInfo = $detail->total_populasi_awal;
            if ($detail->jenis_ternak !== 'unggas_petelur') {
                $populasiInfo .= ' (' . $detail->populasi_awal_jantan . '/' . $detail->populasi_awal_betina . ')';
            }
            
            $sheet->setCellValue('A' . $row, 'Kelompok: ' . $kelompok->nama_kelompok . ' | Tahun Anggaran: ' . $detail->tahun_anggaran . ' | Jenis Ternak: ' . ucfirst(str_replace('_', ' ', $detail->jenis_ternak)) . ' | Populasi Awal: ' . $populasiInfo);
            $sheet->getStyle('A' . $row)->getFont()->setBold(true);
            $sheet->getStyle('A' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFE9ECEF');
            
            $row += 2;
            
            if ($detail->jenis_ternak === 'unggas_petelur') {
                // Layout untuk Unggas Petelur
                // Header baris pertama
                $sheet->setCellValue('A' . $row, 'Tgl Laporan');
                $sheet->setCellValue('B' . $row, 'Tgl Kejadian');
                $sheet->setCellValue('C' . $row, 'Laporan Perkembangan');
                $sheet->setCellValue('G' . $row, 'Populasi Saat Ini');
                $sheet->setCellValue('I' . $row, 'Pelapor');
                $sheet->setCellValue('J' . $row, 'Keterangan');
                $sheet->setCellValue('K' . $row, 'Divalidasi Oleh');
                $sheet->setCellValue('L' . $row, 'Catatan Petugas');
                
                // Merge cells untuk header utama
                $sheet->mergeCells('A' . $row . ':A' . ($row + 1));
                $sheet->mergeCells('B' . $row . ':B' . ($row + 1));
                $sheet->mergeCells('C' . $row . ':F' . $row);
                $sheet->mergeCells('G' . $row . ':H' . $row);
                $sheet->mergeCells('I' . $row . ':I' . ($row + 1));
                $sheet->mergeCells('J' . $row . ':J' . ($row + 1));
                $sheet->mergeCells('K' . $row . ':K' . ($row + 1));
                $sheet->mergeCells('L' . $row . ':L' . ($row + 1));
                
                $row++;
                
                // Header baris kedua
                $sheet->setCellValue('C' . $row, 'Produksi Telur');
                $sheet->setCellValue('D' . $row, 'Mati');
                $sheet->setCellValue('E' . $row, 'Dijual');
                $sheet->setCellValue('F' . $row, 'Hilang');
                $sheet->setCellValue('G' . $row, 'Total Populasi (Ekor)');
                $sheet->setCellValue('H' . $row, 'Total Produksi Telur (Butir)');
                
                // Style header
                $headerRange = 'A' . ($row - 1) . ':L' . $row;
                $sheet->getStyle($headerRange)->getFont()->setBold(true);
                $sheet->getStyle($headerRange)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF0F0F0');
                $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($headerRange)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                
                $row++;
                
                // Data untuk unggas petelur
                foreach ($kelompokData['laporan'] as $laporan) {
                    $sheet->setCellValue('A' . $row, $laporan->created_at);
                    $sheet->setCellValue('B' . $row, $laporan->tgl_kejadian);
                    
                    // Produksi Telur
                    $sheet->setCellValue('C' . $row, $laporan->jenis_laporan === 'lahir' ? $laporan->jantan : '-');
                    // Mati
                    $sheet->setCellValue('D' . $row, $laporan->jenis_laporan === 'mati' ? ($laporan->jantan + $laporan->betina) : '-');
                    // Dijual
                    $sheet->setCellValue('E' . $row, $laporan->jenis_laporan === 'dijual' ? ($laporan->jantan + $laporan->betina) : '-');
                    // Hilang
                    $sheet->setCellValue('F' . $row, $laporan->jenis_laporan === 'hilang' ? ($laporan->jantan + $laporan->betina) : '-');
                    // Total Populasi
                    $sheet->setCellValue('G' . $row, $laporan->populasi_akhir_betina);
                    // Total Produksi
                    $sheet->setCellValue('H' . $row, $laporan->populasi_akhir_jantan);
                    
                    $sheet->setCellValue('I' . $row, $laporan->peternak->pengguna->nama ?? '');
                    $sheet->setCellValue('J' . $row, $laporan->keterangan);
                    $sheet->setCellValue('K' . $row, $laporan->pengguna->nama ?? '');
                    $sheet->setCellValue('L' . $row, $laporan->catatan_petugas);
                    
                    // Border untuk data
                    $sheet->getStyle('A' . $row . ':L' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $sheet->getStyle('A' . $row . ':L' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    
                    $row++;
                }
                
            } else {
                // Layout untuk Ternak Lainnya (Non-Unggas Petelur)
                // Header baris pertama
                $sheet->setCellValue('A' . $row, 'Tgl Laporan');
                $sheet->setCellValue('B' . $row, 'Tgl Kejadian');
                $sheet->setCellValue('C' . $row, 'Laporan Perkembangan');
                $sheet->setCellValue('G' . $row, 'Populasi Saat Ini');
                $sheet->setCellValue('I' . $row, 'Pelapor');
                $sheet->setCellValue('J' . $row, 'Keterangan');
                $sheet->setCellValue('K' . $row, 'Divalidasi Oleh');
                $sheet->setCellValue('L' . $row, 'Catatan Petugas');
                
                // Merge cells untuk header utama
                $sheet->mergeCells('A' . $row . ':A' . ($row + 1));
                $sheet->mergeCells('B' . $row . ':B' . ($row + 1));
                $sheet->mergeCells('C' . $row . ':F' . $row);
                $sheet->mergeCells('G' . $row . ':H' . $row);
                $sheet->mergeCells('I' . $row . ':I' . ($row + 1));
                $sheet->mergeCells('J' . $row . ':J' . ($row + 1));
                $sheet->mergeCells('K' . $row . ':K' . ($row + 1));
                $sheet->mergeCells('L' . $row . ':L' . ($row + 1));
                
                $row++;
                
                // Header baris kedua
                $sheet->setCellValue('C' . $row, 'Lahir');
                $sheet->setCellValue('D' . $row, 'Mati');
                $sheet->setCellValue('E' . $row, 'Dijual');
                $sheet->setCellValue('F' . $row, 'Hilang');
                $sheet->setCellValue('G' . $row, 'Jantan/Betina');
                $sheet->setCellValue('H' . $row, 'Total');
                
                // Style header
                $headerRange = 'A' . ($row - 1) . ':L' . $row;
                $sheet->getStyle($headerRange)->getFont()->setBold(true);
                $sheet->getStyle($headerRange)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF0F0F0');
                $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($headerRange)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                
                $row++;
                
                // Data untuk ternak lainnya
                foreach ($kelompokData['laporan'] as $laporan) {
                    $sheet->setCellValue('A' . $row, $laporan->created_at);
                    $sheet->setCellValue('B' . $row, $laporan->tgl_kejadian);
                    
                    // Lahir
                    $sheet->setCellValue('C' . $row, $laporan->jenis_laporan === 'lahir' ? ($laporan->jantan + $laporan->betina) : '-');
                    // Mati
                    $sheet->setCellValue('D' . $row, $laporan->jenis_laporan === 'mati' ? ($laporan->jantan + $laporan->betina) : '-');
                    // Dijual
                    $sheet->setCellValue('E' . $row, $laporan->jenis_laporan === 'dijual' ? ($laporan->jantan + $laporan->betina) : '-');
                    // Hilang
                    $sheet->setCellValue('F' . $row, $laporan->jenis_laporan === 'hilang' ? ($laporan->jantan + $laporan->betina) : '-');
                    // Jantan/Betina
                    $sheet->setCellValue('G' . $row, $laporan->populasi_akhir_jantan . '/' . $laporan->populasi_akhir_betina);
                    // Total
                    $sheet->setCellValue('H' . $row, $laporan->total_populasi_akhir);
                    
                    $sheet->setCellValue('I' . $row, $laporan->peternak->pengguna->nama ?? '');
                    $sheet->setCellValue('J' . $row, $laporan->keterangan);
                    $sheet->setCellValue('K' . $row, $laporan->pengguna->nama ?? '');
                    $sheet->setCellValue('L' . $row, $laporan->catatan_petugas);
                    
                    // Border untuk data
                    $sheet->getStyle('A' . $row . ':L' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $sheet->getStyle('A' . $row . ':L' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    
                    $row++;
                }
            }
            
            $row += 3; // Space between groups
        }
        
        // Auto size columns
        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $writer = new Xlsx($spreadsheet);
        $filename = 'laporan-per-kelompok' . $tahun . '_' . date('d-m-Y_H-i-s') . '.xlsx';
        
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
        
        // Info download pada baris 1
        $sheet->setCellValue('A1', 'Data diunduh pada: ' . now()->format('d/m/Y H:i:s'));
        
        // Header/Title pada baris 2
        $sheet->setCellValue('A2', 'DATA AKUN PENGGUNA SISTEM');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->mergeCells('A2:G2'); // Merge untuk center title
        
        // Headers tabel pada baris 4
        $headers = ['No', 'Nama', 'Tanggal Lahir', 'Username', 'Role', 'Nama Kelompok', 'Jabatan'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '4', $header);
            $col++;
        }
        
        // Style untuk header tabel
        $sheet->getStyle('A4:G4')->getFont()->setBold(true);
        $sheet->getStyle('A4:G4')->getFill()
              ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
              ->getStartColor()->setARGB('FFF0F0F0');
        $sheet->getStyle('A4:G4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A4:G4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        
        // Data mulai dari baris 5
        $row = 5;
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
            
            // Style untuk data rows
            $sheet->getStyle('A' . $row . ':G' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // Center nomor
            $sheet->getStyle('B' . $row . ':G' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT); // Left align data
            
            $row++;
        }
        
        // Auto size columns untuk readability
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Set minimum width untuk kolom tertentu
        $sheet->getColumnDimension('B')->setWidth(20); // Nama
        $sheet->getColumnDimension('F')->setWidth(25); // Nama Kelompok
        
        $writer = new Xlsx($spreadsheet);
        $filename = 'ekspor-akun_' . date('d-m-Y_H-i-s') . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }
}