<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\DetailBantuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ValidasiLaporanController extends Controller
{
    public function show(Laporan $laporan)
    {
        $laporan->load([
            'detailBantuan.kelompok',
            'peternak.pengguna'
        ]);

        // Cari populasi saat ini dari laporan sebelumnya atau dari detail_bantuan
        $detailBantuan = $laporan->detailBantuan;

        // Cari laporan sebelumnya berdasarkan tanggal/periode dan id detail_bantuan
        $laporanSebelumnya = Laporan::where('id_detail_bantuan', $detailBantuan->id_detail_bantuan)
            ->where('created_at', '<', $laporan->created_at)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($laporanSebelumnya) {
            $populasi_jantan = $laporanSebelumnya->populasi_akhir_jantan;
            $populasi_betina = $laporanSebelumnya->populasi_akhir_betina;
        } else {
            $populasi_jantan = $detailBantuan->populasi_awal_jantan;
            $populasi_betina = $detailBantuan->populasi_awal_betina;
        }

        $total_populasi = $populasi_jantan + $populasi_betina;

        return view('petugas.validasi-laporan', compact('laporan', 'populasi_jantan', 'populasi_betina', 'total_populasi'));
    }

    public function store(Request $request, Laporan $laporan)
    {
        // Validasi input
        $rules = [
            'laporan_sesuai' => 'required|boolean',
            'foto_monitoring' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'catatan_petugas' => 'nullable|string'
        ];

        // Cari populasi saat ini dari laporan sebelumnya atau dari detail_bantuan
        $detailBantuan = $laporan->detailBantuan;

        // Cari laporan sebelumnya berdasarkan tanggal/periode dan id detail_bantuan
        $laporanSebelumnya = Laporan::where('id_detail_bantuan', $detailBantuan->id_detail_bantuan)
            ->where('created_at', '<', $laporan->created_at)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($laporanSebelumnya) {
            $populasi_jantan = $laporanSebelumnya->populasi_akhir_jantan;
            $populasi_betina = $laporanSebelumnya->populasi_akhir_betina;
        } else {
            $populasi_jantan = $detailBantuan->populasi_awal_jantan;
            $populasi_betina = $detailBantuan->populasi_awal_betina;
        }

        // Validasi tambahan jika laporan tidak sesuai
        if (!$request->laporan_sesuai) {
            $detailBantuan = $laporan->detailBantuan;
            
            if ($detailBantuan->jenis_ternak === 'unggas_petelur') {
                if ($laporan->jenis_laporan === 'lahir') {
                    $rules['jumlah_produksi'] = 'required|integer|min:1';
                } else {
                    $rules['jumlah_ekor'] = 'required|integer|min:1|max:' . $populasi_betina;
                }
            } else {
                $rules['jumlah_jantan'] = 'required|integer|min:0';
                $rules['jumlah_betina'] = 'required|integer|min:0';
                
                // Validasi tidak boleh melebihi populasi saat ini untuk laporan selain 'lahir'
                if ($laporan->jenis_laporan !== 'lahir') {
                    $rules['jumlah_jantan'] .= '|max:' . $populasi_jantan;
                    $rules['jumlah_betina'] .= '|max:' . $populasi_betina;
                }
            }
        }

        $request->validate($rules);

        DB::transaction(function () use ($request, $laporan) {
            $detailBantuan = $laporan->detailBantuan;
            
            // Upload foto monitoring jika ada
            $fotoMonitoring = null;
            if ($request->hasFile('foto_monitoring')) {
                $fotoMonitoring = $request->file('foto_monitoring')->store('monitoring', 'public');
            }

            // Update laporan
            $updateData = [
                'tgl_monitoring' => now(),
                'id_pengguna' => Auth::id(),
                'foto_monitoring' => $fotoMonitoring,
                'catatan_petugas' => $request->catatan_petugas
            ];

            // Jika laporan tidak sesuai, perbarui data populasi
            if (!$request->laporan_sesuai) {
                $this->revertPopulation($detailBantuan, $laporan);
                $this->applyCorrection($detailBantuan, $laporan, $request);

                $this->updateSubsequentReports($laporan);
            }

            $laporan->update($updateData);
        });

        return redirect()->route('petugas.dashboard')
            ->with('success', 'Laporan berhasil divalidasi!');
    }

    private function revertPopulation($detailBantuan, $laporan)
    {
        $multiplier = $laporan->jenis_laporan === 'lahir' ? -1 : 1;
        
        if ($detailBantuan->jenis_ternak === 'unggas_petelur') {
            if ($laporan->jenis_laporan === 'lahir') {
                $laporan->populasi_akhir_jantan += $multiplier * $laporan->jantan;
            } else {
                $laporan->populasi_akhir_betina += $multiplier * $laporan->betina;
            }
        } else {
            $laporan->populasi_akhir_jantan += $multiplier * $laporan->jantan;
            $laporan->populasi_akhir_betina += $multiplier * $laporan->betina;
        }
        
        $laporan->total_populasi_akhir = $laporan->populasi_akhir_jantan + $laporan->populasi_akhir_betina;
        $laporan->save();
    }

    private function applyCorrection($detailBantuan, $laporan, $request)
    {
        $multiplier = $laporan->jenis_laporan === 'lahir' ? 1 : -1;
        
        if ($detailBantuan->jenis_ternak === 'unggas_petelur') {
            if ($laporan->jenis_laporan === 'lahir') {
                $jumlah = $request->jumlah_produksi;
                $laporan->populasi_akhir_jantan += $multiplier * $jumlah;
                $laporan->jantan = $jumlah;
                $laporan->betina = 0;
            } else {
                $jumlah = $request->jumlah_ekor;
                $laporan->populasi_akhir_betina += $multiplier * $jumlah;
                $laporan->betina = $jumlah;
                $laporan->jantan = 0;
            }
        } else {
            $jantan = $request->jumlah_jantan;
            $betina = $request->jumlah_betina;
            
            $laporan->populasi_akhir_jantan += $multiplier * $jantan;
            $laporan->populasi_akhir_betina += $multiplier * $betina;
            
            $laporan->jantan = $jantan;
            $laporan->betina = $betina;
        }
        
        $laporan->total_populasi_akhir = $laporan->populasi_akhir_jantan + $laporan->populasi_akhir_betina;
        $laporan->save();
    }

    private function updateSubsequentReports($laporan)
    {
        // Ambil semua laporan setelah laporan yang dikoreksi
        $laporanBerikutnya = Laporan::with('detailBantuan')
            ->where('id_detail_bantuan', $laporan->id_detail_bantuan) // Perbaikan: gunakan id_detail_bantuan
            ->where('created_at', '>', $laporan->created_at)
            ->orderBy('created_at')
            ->get();

        // Mulai dari populasi akhir laporan yang baru dikoreksi
        $popJantan = $laporan->populasi_akhir_jantan;
        $popBetina = $laporan->populasi_akhir_betina;

        foreach ($laporanBerikutnya as $lap) {
            $jenisTernak = $lap->detailBantuan->jenis_ternak;

            // Update populasi awal berdasarkan laporan sebelumnya
            // $lap->populasi_awal_jantan = $popJantan;
            // $lap->populasi_awal_betina = $popBetina;
            // $lap->total_populasi_awal = $popJantan + $popBetina;

            // Hitung ulang populasi akhir berdasarkan jenis laporan
            if ($jenisTernak === 'unggas_petelur') {
                if ($lap->jenis_laporan === 'lahir') {
                    $popJantan += $lap->jantan; // Tambah produksi
                    $popBetina += 0; // Unggas petelur tidak menghasilkan betina baru
                } else {
                    $popJantan -= 0;
                    $popBetina -= $lap->betina; // Kurangi betina
                }
            } else {
                if ($lap->jenis_laporan === 'lahir') {
                    $popJantan += $lap->jantan; // Tambah kelahiran jantan
                    $popBetina += $lap->betina;  // Tambah kelahiran betina
                } else {
                    $popJantan -= $lap->jantan; // Kurangi untuk mati/sakit/dijual
                    $popBetina -= $lap->betina;  // Kurangi untuk mati/sakit/dijual
                }
            }

            // Update populasi akhir
            $lap->populasi_akhir_jantan = $popJantan;
            $lap->populasi_akhir_betina = $popBetina;
            $lap->total_populasi_akhir = $popJantan + $popBetina;
            
            $lap->save();
        }
    }
}