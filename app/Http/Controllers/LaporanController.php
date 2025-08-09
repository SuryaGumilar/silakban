<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\DetailBantuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        return redirect()->route('peternak.dashboard');
    }

    public function create()
    {
        $pengguna = Auth::guard('pengguna')->user();
        $peternak = $pengguna->peternak;
        
        $kelompok = $peternak->kelompok;
        $detailBantuan = $kelompok->detailBantuan()->orderByDesc('tahun_anggaran')->first();

        if (!$detailBantuan) {
            return redirect()->route('peternak.dashboard')
                ->with('error', 'Data detail bantuan tidak ditemukan untuk kelompok Anda.');
        }

        $isUnggas = $detailBantuan->jenis_ternak === 'unggas_petelur';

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

        return view('peternak.laporan.create', compact(
            'detailBantuan',
            'isUnggas',
            'populasiJantan',
            'populasiBetina',
            'totalPopulasi'
        ));
    }

    public function store(Request $request)
    {
        $peternak = Auth::user()->peternak;
        $detailBantuan = DetailBantuan::where('id_kelompok', $peternak->id_kelompok)
            ->orderByDesc('tahun_anggaran')
            ->first();

        $isUnggas = $detailBantuan->jenis_ternak === 'unggas_petelur';

        // Ambil laporan terakhir untuk mendapatkan populasi saat ini
        $laporanTerakhir = Laporan::where('id_detail_bantuan', $detailBantuan->id_detail_bantuan)
        ->orderByDesc('created_at')
        ->first();

        $jantanSekarang = $laporanTerakhir->populasi_akhir_jantan ?? $detailBantuan->populasi_awal_jantan;
        $betinaSekarang = $laporanTerakhir->populasi_akhir_betina ?? $detailBantuan->populasi_awal_betina;        

        // Validasi dasar
        $rules = [
            'jenis_laporan' => $isUnggas 
                ? 'required|in:produksi_telur,mati,hilang,dijual' 
                : 'required|in:lahir,mati,hilang,dijual',
            'tgl_kejadian' => 'required|date|before_or_equal:today',
            'keterangan' => 'nullable|string|max:1000',
            'foto_laporan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ];

        // TAMBAHAN VALIDASI UNTUK UNGGAS vs TERNAK BIASA
        if ($isUnggas) {
            $rules['jumlah'] = 'required|integer|min:1';
            
            // Validasi maksimal untuk unggas (selain produksi_telur)
            if ($request->jenis_laporan !== 'produksi_telur') {
                $rules['jumlah'] = 'required|integer|min:1|max:' . $betinaSekarang;
            }
        } else {
            $rules['jantan'] = 'required|integer|min:0';
            $rules['betina'] = 'required|integer|min:0';
            
            // Validasi untuk ternak biasa (selain lahir)
            if ($request->jenis_laporan !== 'lahir') {
                $rules['jantan'] = 'required|integer|min:0|max:' . $jantanSekarang;
                $rules['betina'] = 'required|integer|min:0|max:' . $betinaSekarang;
            }
        }

        // TAMBAHAN PESAN ERROR KHUSUS
        $messages = [
            'tgl_kejadian.before_or_equal' => 'Tanggal kejadian tidak boleh di masa depan.',
            'foto_laporan.image' => 'File harus berupa gambar.',
            'foto_laporan.max' => 'Ukuran file maksimal 2MB.',
        ];

        if ($isUnggas) {
            $messages['jumlah.max'] = 'Jumlah tidak boleh melebihi populasi saat ini (' . $betinaSekarang . ').';
            $messages['jumlah.min'] = 'Jumlah minimal 1.';
        } else {
            $messages['jantan.max'] = 'Jumlah jantan tidak boleh melebihi populasi saat ini (' . $jantanSekarang . ').';
            $messages['betina.max'] = 'Jumlah betina tidak boleh melebihi populasi saat ini (' . $betinaSekarang . ').';
        }

        $request->validate($rules, $messages);

        // GANTI VALIDASI TOTAL UNTUK TERNAK BIASA
        if (!$isUnggas && ($request->jantan + $request->betina) == 0) {
            return back()->withErrors([
                'jantan' => 'Total jumlah jantan dan betina tidak boleh 0.',
                'betina' => 'Total jumlah jantan dan betina tidak boleh 0.'
            ]
            )->withInput();
        }

        // Upload foto jika ada
        $fotoPath = null;
        if ($request->hasFile('foto_laporan')) {
            $fotoPath = $request->file('foto_laporan')->store('laporan', 'public');
        }

        // Hitung perubahan populasi
        $jantanDelta = 0;
        $betinaDelta = 0;

        if ($isUnggas) {
            if ($request->jenis_laporan === 'produksi_telur') {
                $jenisLaporan = 'lahir';
                $jantan = $request->jumlah;
                $betina = 0;
            } else {
                $jenisLaporan = $request->jenis_laporan;
                $jantan = 0;
                $betina = $request->jumlah;
            }

            switch ($request->jenis_laporan) {
                case 'mati':
                case 'hilang':
                case 'dijual':
                    $betinaDelta = -$request->jumlah;
                    break;
                case 'produksi_telur':
                    $jantanDelta = $request->jumlah;
                    break;
            }

        } else {
            $jenisLaporan = $request->jenis_laporan;
            $jantan = $request->jantan;
            $betina = $request->betina;

            switch ($jenisLaporan) {
                case 'mati':
                case 'hilang':
                case 'dijual':
                    $jantanDelta = -$jantan;
                    $betinaDelta = -$betina;
                    break;
                case 'lahir':
                    $jantanDelta = $jantan;
                    $betinaDelta = $betina;
                    break;
            }
        }

        // Hitung populasi akhir
        $jantanBaru = $jantanSekarang + $jantanDelta;
        $betinaBaru = $betinaSekarang + $betinaDelta;
        $totalBaru = $jantanBaru + $betinaBaru;

        // GANTI BAGIAN PENYIMPANAN
        Laporan::create([
            'id_detail_bantuan' => $detailBantuan->id_detail_bantuan,
            'tgl_laporan' => now()->toDateString(),
            'tgl_kejadian' => $request->tgl_kejadian,
            'id_peternak' => $peternak->id_peternak,
            'jenis_laporan' => $jenisLaporan,
            'jantan' => $jantan,
            'betina' => $betina,
            'keterangan' => $request->keterangan,
            'foto_laporan' => $fotoPath,
            'populasi_akhir_jantan' => $jantanBaru,
            'populasi_akhir_betina' => $betinaBaru,
            'total_populasi_akhir' => $totalBaru
        ]);

        return redirect()->route('peternak.dashboard')
            ->with('success', 'Laporan berhasil dibuat!');
    }

    public function show(Laporan $laporan)
    {
        // Ambil id_kelompok dari peternak yang sedang login
        $idKelompokLogin = Auth::user()->peternak->kelompok->id_kelompok ?? null;

        // Ambil id_kelompok dari laporan (melalui detail_bantuan)
        $idKelompokLaporan = $laporan->detailBantuan->kelompok->id_kelompok ?? null;

        // Cek apakah laporan boleh diedit
        if ($idKelompokLogin === null || $idKelompokLaporan === null || $idKelompokLogin !== $idKelompokLaporan) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $laporan->load(['peternak.pengguna', 'detailBantuan.kelompok']);
        
        return view('peternak.laporan.show', compact('laporan'));
    }

    public function edit(Laporan $laporan)
    {
        // Ambil id_kelompok dari peternak yang sedang login
        $idKelompokLogin = Auth::user()->peternak->kelompok->id_kelompok ?? null;

        // Ambil id_kelompok dari laporan (melalui detail_bantuan)
        $idKelompokLaporan = $laporan->detailBantuan->kelompok->id_kelompok ?? null;

        // Cek apakah laporan boleh diedit
        if ($idKelompokLogin === null || $idKelompokLaporan === null || $idKelompokLogin !== $idKelompokLaporan) {
            abort(403, 'Akses tidak diizinkan.');
        }

        // Pastikan hanya bisa edit dalam 30 menit setelah laporan dibuat
        if ($laporan->created_at->lt(now()->subMinutes(30)) && $laporan->id_pengguna !== null) {
            return redirect()->route('peternak.laporan.show', $laporan)
                ->with('error', 'Laporan hanya dapat diedit dalam 30 menit setelah dibuat/jika sudah divalidasi oleh petugas.');
        }

        $peternak = Auth::user()->peternak;
        $detailBantuan = DetailBantuan::where('id_kelompok', $peternak->id_kelompok)
            ->orderByDesc('tahun_anggaran')
            ->first();

        // Cari laporan sebelumnya berdasarkan tanggal/periode dan id detail_bantuan
        $laporanSebelumnya = Laporan::where('id_detail_bantuan', $detailBantuan->id_detail_bantuan)
            ->where('created_at', '<', $laporan->created_at)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($laporanSebelumnya) {
            // Populasi dari laporan terbaru
            $populasiJantan = $laporanSebelumnya->populasi_akhir_jantan;
            $populasiBetina = $laporanSebelumnya->populasi_akhir_betina;
            $totalPopulasi = $laporanSebelumnya->total_populasi_akhir;
        } else {
            // Jika belum ada laporan, pakai populasi awal dari detail bantuan
            $populasiJantan = $detailBantuan->populasi_awal_jantan;
            $populasiBetina = $detailBantuan->populasi_awal_betina;
            $totalPopulasi = $detailBantuan->total_populasi_awal;
        }

        $detailBantuan = $laporan->detailBantuan;

        $isUnggas = $detailBantuan->jenis_ternak === 'unggas_petelur';

        return view('peternak.laporan.edit', compact(
            'laporan',
            'detailBantuan',
            'isUnggas', 
            'populasiJantan',
            'populasiBetina',
            'totalPopulasi'
        ));
    }

    public function update(Request $request, Laporan $laporan)
    {
        // Ambil id_kelompok dari peternak yang sedang login
        $idKelompokLogin = Auth::user()->peternak->kelompok->id_kelompok ?? null;

        // Ambil id_kelompok dari laporan (melalui detail_bantuan)
        $idKelompokLaporan = $laporan->detailBantuan->kelompok->id_kelompok ?? null;

        // Cek apakah laporan boleh diedit
        if ($idKelompokLogin === null || $idKelompokLaporan === null || $idKelompokLogin !== $idKelompokLaporan) {
            abort(403, 'Akses tidak diizinkan.');
        }

        // Pastikan hanya bisa edit dalam 30 menit setelah laporan dibuat
        if ($laporan->created_at->lt(now()->subMinutes(30)) && $laporan->id_pengguna !== null) {
            return redirect()->route('peternak.laporan.show', $laporan)
                ->with('error', 'Laporan hanya dapat diedit dalam 30 menit setelah dibuat/jika sudah divalidasi oleh petugas.');
        }

        $detailBantuan = $laporan->detailBantuan;

        $isUnggas = $detailBantuan->jenis_ternak === 'unggas_petelur';

        // Validasi dasar
        $rules = [
            'jenis_laporan' => $isUnggas 
                ? 'required|in:produksi_telur,mati,hilang,dijual' 
                : 'required|in:lahir,mati,hilang,dijual',
            'tgl_kejadian' => 'required|date|before_or_equal:today',
            'keterangan' => 'nullable|string|max:1000',
            'foto_laporan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ];

        // TAMBAHAN VALIDASI UNTUK UNGGAS vs TERNAK BIASA
        if ($isUnggas) {
            $rules['jumlah'] = 'required|integer|min:1';
            
            // Validasi maksimal untuk unggas (selain produksi_telur)
            if ($request->jenis_laporan !== 'produksi_telur') {
                $rules['jumlah'] = 'required|integer|min:1|max:' . $laporan->populasi_akhir_betina;
            }
        } else {
            $rules['jantan'] = 'required|integer|min:0';
            $rules['betina'] = 'required|integer|min:0';
            
            // Validasi untuk ternak biasa (selain lahir)
            if ($request->jenis_laporan !== 'lahir') {
                $rules['jantan'] = 'required|integer|min:0|max:' . $laporan->populasi_akhir_jantan;
                $rules['betina'] = 'required|integer|min:0|max:' . $laporan->populasi_akhir_betina;
            }
        }

        // TAMBAHAN PESAN ERROR KHUSUS
        $messages = [
            'tgl_kejadian.before_or_equal' => 'Tanggal kejadian tidak boleh di masa depan.',
            'foto_laporan.image' => 'File harus berupa gambar.',
            'foto_laporan.max' => 'Ukuran file maksimal 2MB.'
        ];

        if ($isUnggas) {
            $messages['jumlah.max'] = 'Jumlah tidak boleh melebihi populasi saat ini (' . $laporan->populasi_akhir_betina . ').';
            $messages['jumlah.min'] = 'Jumlah minimal 1.';
        } else {
            $messages['jantan.max'] = 'Jumlah jantan tidak boleh melebihi populasi saat ini (' . $laporan->populasi_akhir_jantan . ').';
            $messages['betina.max'] = 'Jumlah betina tidak boleh melebihi populasi saat ini (' . $laporan->populasi_akhir_betina . ').';
        }

        $request->validate($rules, $messages);

        // GANTI VALIDASI TOTAL UNTUK TERNAK BIASA
        if (!$isUnggas && ($request->jantan + $request->betina) == 0) {
            return back()->withErrors([
                'jantan' => 'Total jumlah jantan dan betina tidak boleh 0.',
                'betina' => 'Total jumlah jantan dan betina tidak boleh 0.'
            ]
            )->withInput();
        }

        // Upload foto jika ada
        $fotoPath = null;
        if ($request->hasFile('foto_laporan')) {
            $fotoPath = $request->file('foto_laporan')->store('laporan', 'public');
        }

        // Step 1: Rollback efek laporan sebelumnya
        $prevJenisLaporan = $laporan->jenis_laporan;
        $prevJantan = $laporan->jantan;
        $prevBetina = $laporan->betina;

        if ($isUnggas) {
            if ($prevJenisLaporan !== 'produksi_telur') {
                // laporan unggas selain produksi_telur berarti betina dikurangi
                $laporan->populasi_akhir_betina += $prevBetina;
            } else {
                $laporan->populasi_akhir_jantan -= $prevJantan;
            }
        } else {
            if ($prevJenisLaporan === 'lahir') {
                // rollback kelahiran = kurangi populasi
                $laporan->populasi_akhir_jantan -= $prevJantan;
                $laporan->populasi_akhir_betina -= $prevBetina;
            } else {
                // rollback selain lahir = tambahkan kembali
                $laporan->populasi_akhir_jantan += $prevJantan;
                $laporan->populasi_akhir_betina += $prevBetina;
            }
        }

        // Step 2: Terapkan nilai baru
        $newJantan = 0;
        $newBetina = 0;

        if ($isUnggas) {
            if ($prevJenisLaporan === 'produksi_telur') {
                $prevJenisLaporan = 'lahir';
                $newJantan = $request->jumlah;
                $laporan->populasi_akhir_jantan += $newJantan;
            } else {
                $newBetina = $request->jumlah;
                $laporan->populasi_akhir_betina -= $newBetina;
            }
        } else {
            $newJantan = $request->jantan;
            $newBetina = $request->betina;

            if ($prevJenisLaporan === 'lahir') {
                $laporan->populasi_akhir_jantan += $newJantan;
                $laporan->populasi_akhir_betina += $newBetina;
            } else {
                $laporan->populasi_akhir_jantan -= $newJantan;
                $laporan->populasi_akhir_betina -= $newBetina;
            }
        }

        $laporan->total_populasi_akhir = $laporan->populasi_akhir_jantan + $laporan->populasi_akhir_betina;

        $laporan->save();

        $dataUpdate = [
            'tgl_kejadian' => $request->tgl_kejadian,
            'keterangan' => $request->keterangan,
            'foto_laporan' => $fotoPath
        ];
    
        if ($isUnggas) {
            if ($prevJenisLaporan === 'produksi_telur') {
                $dataUpdate['jenis_laporan'] = 'lahir';
                $dataUpdate['jantan'] = $request->jumlah;
                $dataUpdate['betina'] = 0;
            } else {
                $dataUpdate['jenis_laporan'] = $prevJenisLaporan;
                $dataUpdate['jantan'] = 0;
                $dataUpdate['betina'] = $request->jumlah;
            }
        } else {
            $dataUpdate['jenis_laporan'] = $prevJenisLaporan;
            $dataUpdate['jantan'] = $request->jantan;
            $dataUpdate['betina'] = $request->betina;
        }
    
        $laporan->update($dataUpdate);

        $laporanBerikutnya = Laporan::with('detailBantuan')
            ->where('id_detail_bantuan', $laporan->id_detail_bantuan)
            ->where('created_at', '>', $laporan->created_at)
            ->orderBy('created_at')
            ->get();

        $popJantan = $laporan->populasi_akhir_jantan;
        $popBetina = $laporan->populasi_akhir_betina;

        foreach ($laporanBerikutnya as $lap) {
            $jenisTernak = $lap->detailBantuan->jenis_ternak;

            // Rollback dulu ke populasi sebelumnya
            if ($lap->jenis_ternak === 'unggas_petelur') {
                if ($lap->jenis_laporan === 'lahir') {
                    $popJantan += $lap->jantan;
                } else {
                    $popBetina -= $lap->betina;
                }
            } else {
                if ($lap->jenis_laporan === 'lahir') {
                    $popJantan += $lap->jantan;
                    $popBetina += $lap->betina;
                } else {
                    $popJantan -= $lap->jantan;
                    $popBetina -= $lap->betina;
                }
            }
        
            $lap->populasi_akhir_jantan = $popJantan;
            $lap->populasi_akhir_betina = $popBetina;
            $lap->total_populasi_akhir = $popJantan + $popBetina;
            $lap->save();
        }
    
        return redirect()->route('peternak.laporan.show', $laporan)
            ->with('success', 'Laporan berhasil diperbarui!');
    }

    public function destroy(Laporan $laporan)
    {
        // Ambil id_kelompok dari peternak yang sedang login
        $idKelompokLogin = Auth::user()->peternak->kelompok->id_kelompok ?? null;

        // Ambil id_kelompok dari laporan (melalui detail_bantuan)
        $idKelompokLaporan = $laporan->detailBantuan->kelompok->id_kelompok ?? null;

        // Cek apakah laporan boleh diedit
        if ($idKelompokLogin === null || $idKelompokLaporan === null || $idKelompokLogin !== $idKelompokLaporan) {
            abort(403, 'Akses tidak diizinkan.');
        }

        // Pastikan hanya bisa hapus dalam 30 menit setelah laporan dibuat
        if ($laporan->created_at->lt(now()->subMinutes(30))  && $laporan->id_pengguna !== null) {
            return redirect()->route('peternak.laporan.show', $laporan)
                ->with('error', 'Laporan hanya dapat dihapus dalam 30 menit setelah dibuat/jika sudah divalidasi oleh petugas.');
        }

        $detailBantuan = $laporan->detailBantuan;
        $isUnggas = $detailBantuan->jenis_ternak === 'unggas_petelur';

        // Step 1: Rollback efek laporan yang akan dihapus dari laporan sebelumnya
        $laporanSebelumnya = Laporan::with('detailBantuan')
            ->where('id_detail_bantuan', $laporan->id_detail_bantuan)
            ->where('created_at', '<', $laporan->created_at)
            ->orderBy('created_at', 'desc')
            ->first();

        $popJantan = 0;
        $popBetina = 0;

        if ($laporanSebelumnya) {
            // Ambil populasi dari laporan sebelumnya
            $popJantan = $laporanSebelumnya->populasi_akhir_jantan;
            $popBetina = $laporanSebelumnya->populasi_akhir_betina;
        } else {
            // Jika tidak ada laporan sebelumnya, ambil populasi awal dari detail bantuan
            $popJantan = $detailBantuan->populasi_awal_jantan ?? 0;
            $popBetina = $detailBantuan->populasi_awal_betina ?? 0;
        }

        // Step 2: Update semua laporan yang lebih baru dengan populasi yang benar
        $laporanBerikutnya = Laporan::with('detailBantuan')
            ->where('id_detail_bantuan', $laporan->id_detail_bantuan)
            ->where('created_at', '>', $laporan->created_at)
            ->orderBy('created_at')
            ->get();

        foreach ($laporanBerikutnya as $lap) {
            $jenisTernak = $lap->detailBantuan->jenis_ternak;
            $isUnggas = $jenisTernak === 'unggas_petelur';

            // Terapkan efek laporan ini ke populasi
            if ($isUnggas) {
                if ($lap->jenis_laporan === 'lahir') {
                    $popJantan += $lap->jantan;
                } else {
                    // mati, hilang, dijual - kurangi betina
                    $popBetina -= $lap->betina;
                }
            } else {
                if ($lap->jenis_laporan === 'lahir') {
                    $popJantan += $lap->jantan;
                    $popBetina += $lap->betina;
                } else {
                    // mati, hilang, dijual - kurangi populasi
                    $popJantan -= $lap->jantan;
                    $popBetina -= $lap->betina;
                }
            }

            // Update populasi akhir laporan ini
            $lap->populasi_akhir_jantan = $popJantan;
            $lap->populasi_akhir_betina = $popBetina;
            $lap->total_populasi_akhir = $popJantan + $popBetina;
            $lap->save();
        }

        // Step 3: Hapus foto jika ada
        if ($laporan->foto_laporan) {
            Storage::disk('public')->delete($laporan->foto_laporan);
        }

        // Step 4: Hapus laporan
        $laporan->delete();

        return redirect()->route('peternak.dashboard')
            ->with('success', 'Laporan berhasil dihapus!');
    }
}