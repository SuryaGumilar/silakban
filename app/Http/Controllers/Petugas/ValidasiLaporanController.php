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

        return view('petugas.validasi-laporan', compact('laporan'));
    }

    public function store(Request $request, Laporan $laporan)
    {
        // Validasi input
        $rules = [
            'laporan_sesuai' => 'required|boolean',
            'foto_monitoring' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'catatan_petugas' => 'nullable|string'
        ];

        // Validasi tambahan jika laporan tidak sesuai
        if (!$request->laporan_sesuai) {
            $detailBantuan = $laporan->detailBantuan;
            
            if ($detailBantuan->jenis_ternak === 'unggas_petelur') {
                if ($laporan->jenis_laporan === 'lahir') {
                    $rules['jumlah_produksi'] = 'required|integer|min:0';
                } else {
                    $rules['jumlah_ekor'] = 'required|integer|min:0|max:' . $detailBantuan->populasi_akhir_betina;
                }
            } else {
                $rules['jumlah_jantan'] = 'required|integer|min:0';
                $rules['jumlah_betina'] = 'required|integer|min:0';
                
                // Validasi tidak boleh melebihi populasi saat ini untuk laporan selain 'lahir'
                if ($laporan->jenis_laporan !== 'lahir') {
                    $rules['jumlah_jantan'] .= '|max:' . $detailBantuan->populasi_akhir_jantan;
                    $rules['jumlah_betina'] .= '|max:' . $detailBantuan->populasi_akhir_betina;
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
                // Kembalikan data ke kondisi sebelum laporan peternak
                $this->revertPopulation($detailBantuan, $laporan);
                
                // Terapkan data koreksi dari petugas
                $this->applyCorrection($detailBantuan, $laporan, $request);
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
                $detailBantuan->populasi_akhir_jantan += $multiplier * $laporan->jantan;
            } else {
                $detailBantuan->populasi_akhir_betina += $multiplier * $laporan->betina;
            }
        } else {
            $detailBantuan->populasi_akhir_jantan += $multiplier * $laporan->jantan;
            $detailBantuan->populasi_akhir_betina += $multiplier * $laporan->betina;
        }
        
        $detailBantuan->total_populasi_akhir = $detailBantuan->populasi_akhir_jantan + $detailBantuan->populasi_akhir_betina;
        $detailBantuan->save();
    }

    private function applyCorrection($detailBantuan, $laporan, $request)
    {
        $multiplier = $laporan->jenis_laporan === 'lahir' ? 1 : -1;
        
        if ($detailBantuan->jenis_ternak === 'unggas_petelur') {
            if ($laporan->jenis_laporan === 'lahir') {
                $jumlah = $request->jumlah_produksi;
                $detailBantuan->populasi_akhir_jantan += $multiplier * $jumlah;
                $laporan->jantan = $jumlah;
                $laporan->betina = 0;
            } else {
                $jumlah = $request->jumlah_ekor;
                $detailBantuan->populasi_akhir_betina += $multiplier * $jumlah;
                $laporan->betina = $jumlah;
                $laporan->jantan = 0;
            }
        } else {
            $jantan = $request->jumlah_jantan;
            $betina = $request->jumlah_betina;
            
            $detailBantuan->populasi_akhir_jantan += $multiplier * $jantan;
            $detailBantuan->populasi_akhir_betina += $multiplier * $betina;
            
            $laporan->jantan = $jantan;
            $laporan->betina = $betina;
        }
        
        $detailBantuan->total_populasi_akhir = $detailBantuan->populasi_akhir_jantan + $detailBantuan->populasi_akhir_betina;
        $detailBantuan->save();
        $laporan->save();
    }
}