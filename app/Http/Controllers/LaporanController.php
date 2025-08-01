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
        // Ambil data peternak yang sedang login
        $peternak = Auth::user()->peternak;
        
        // Ambil detail bantuan dari kelompok peternak
        $detailBantuan = DetailBantuan::where('id_kelompok', $peternak->id_kelompok)
            ->orderByDesc('tahun_anggaran')
            ->first();

        if (!$detailBantuan) {
            return redirect()->route('peternak.dashboard')
                ->with('error', 'Data detail bantuan tidak ditemukan untuk kelompok Anda.');
        }

        $isUnggas = $detailBantuan->jenis_ternak === 'unggas_petelur';

        return view('peternak.laporan.create', compact('detailBantuan', 'isUnggas'));
    }

    public function store(Request $request)
    {
        $peternak = Auth::user()->peternak;
        $detailBantuan = DetailBantuan::where('id_kelompok', $peternak->id_kelompok)
            ->orderByDesc('tahun_anggaran')
            ->first();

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
                $rules['jumlah'] = 'required|integer|min:1|max:' . $detailBantuan->populasi_betina_akhir;
            }
        } else {
            $rules['jantan'] = 'required|integer|min:0';
            $rules['betina'] = 'required|integer|min:0';
            
            // Validasi untuk ternak biasa (selain lahir)
            if ($request->jenis_laporan !== 'lahir') {
                $rules['jantan'] = 'required|integer|min:0|max:' . $detailBantuan->populasi_jantan_akhir;
                $rules['betina'] = 'required|integer|min:0|max:' . $detailBantuan->populasi_betina_akhir;
            }
        }

        // TAMBAHAN PESAN ERROR KHUSUS
        $messages = [
            'tgl_kejadian.before_or_equal' => 'Tanggal kejadian tidak boleh di masa depan.',
            'foto_laporan.image' => 'File harus berupa gambar.',
            'foto_laporan.max' => 'Ukuran file maksimal 2MB.'
        ];

        if ($isUnggas) {
            $messages['jumlah.max'] = 'Jumlah tidak boleh melebihi populasi saat ini (' . $detailBantuan->populasi_betina_akhir . ').';
            $messages['jumlah.min'] = 'Jumlah minimal 1.';
        } else {
            $messages['jantan.max'] = 'Jumlah jantan tidak boleh melebihi populasi saat ini (' . $detailBantuan->populasi_jantan_akhir . ').';
            $messages['betina.max'] = 'Jumlah betina tidak boleh melebihi populasi saat ini (' . $detailBantuan->populasi_betina_akhir . ').';
        }

        $request->validate($rules, $messages);

        // GANTI VALIDASI TOTAL UNTUK TERNAK BIASA
        if (!$isUnggas && ($request->jantan + $request->betina) == 0) {
            return back()->withErrors(['jantan' => 'Total jumlah jantan dan betina tidak boleh 0.'])->withInput();
        }

        // Upload foto jika ada
        $fotoPath = null;
        if ($request->hasFile('foto_laporan')) {
            $fotoPath = $request->file('foto_laporan')->store('laporan', 'public');
        }

        // GANTI BAGIAN PENYIMPANAN
        $dataLaporan = [
            'id_detail_bantuan' => $detailBantuan->id_detail_bantuan,
            'tgl_laporan' => now()->toDateString(),
            'tgl_kejadian' => $request->tgl_kejadian,
            'id_peternak' => $peternak->id_peternak,
            'id_pengguna' => Auth::id(),
            'keterangan' => $request->keterangan,
            'foto_laporan' => $fotoPath
        ];

        if ($isUnggas) {
            // Untuk unggas petelur
            if ($request->jenis_laporan === 'produksi_telur') {
                $dataLaporan['jenis_laporan'] = 'lahir'; // Simpan sebagai 'lahir' di database
                $dataLaporan['jantan'] = $request->jumlah; // Jumlah telur masuk ke kolom jantan
                $dataLaporan['betina'] = 0;
            } else {
                $dataLaporan['jenis_laporan'] = $request->jenis_laporan;
                $dataLaporan['jantan'] = 0;
                $dataLaporan['betina'] = $request->jumlah; // Jumlah ekor masuk ke kolom betina
            }
        } else {
            // Untuk ternak biasa
            $dataLaporan['jenis_laporan'] = $request->jenis_laporan;
            $dataLaporan['jantan'] = $request->jantan;
            $dataLaporan['betina'] = $request->betina;
        }

        Laporan::create($dataLaporan);

        return redirect()->route('peternak.dashboard')
            ->with('success', 'Laporan berhasil dibuat!');
    }

    public function show(Laporan $laporan)
    {
        // Pastikan laporan milik peternak yang login
        if ($laporan->id_peternak !== Auth::user()->peternak->id_peternak) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $laporan->load(['peternak.pengguna', 'detailBantuan.kelompok']);
        
        return view('peternak.laporan.show', compact('laporan'));
    }

    public function edit(Laporan $laporan)
    {
        // Pastikan laporan milik peternak yang login
        if ($laporan->id_peternak !== Auth::user()->peternak->id_peternak) {
            abort(403, 'Akses tidak diizinkan.');
        }

        // Pastikan hanya bisa edit di hari laporan dibuat
        if ($laporan->tgl_laporan !== now()->toDateString()) {
            return redirect()->route('peternak.laporan.show', $laporan)
                ->with('error', 'Laporan hanya dapat diedit pada hari laporan dibuat.');
        }

        $detailBantuan = $laporan->detailBantuan;

        $isUnggas = $detailBantuan->jenis_ternak === 'unggas_petelur';

        return view('peternak.laporan.edit', compact('laporan', 'detailBantuan', 'isUnggas'));
    }

    public function update(Request $request, Laporan $laporan)
    {
        // Pastikan laporan milik peternak yang login
        if ($laporan->id_peternak !== Auth::user()->peternak->id_peternak) {
            abort(403, 'Akses tidak diizinkan.');
        }

        // Pastikan hanya bisa edit di hari laporan dibuat
        if ($laporan->tgl_laporan !== now()->toDateString()) {
            return redirect()->route('peternak.laporan.show', $laporan)
                ->with('error', 'Laporan hanya dapat diedit pada hari laporan dibuat.');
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
                $rules['jumlah'] = 'required|integer|min:1|max:' . $detailBantuan->populasi_betina_akhir;
            }
        } else {
            $rules['jantan'] = 'required|integer|min:0';
            $rules['betina'] = 'required|integer|min:0';
            
            // Validasi untuk ternak biasa (selain lahir)
            if ($request->jenis_laporan !== 'lahir') {
                $rules['jantan'] = 'required|integer|min:0|max:' . $detailBantuan->populasi_jantan_akhir;
                $rules['betina'] = 'required|integer|min:0|max:' . $detailBantuan->populasi_betina_akhir;
            }
        }

        // TAMBAHAN PESAN ERROR KHUSUS
        $messages = [
            'tgl_kejadian.before_or_equal' => 'Tanggal kejadian tidak boleh di masa depan.',
            'foto_laporan.image' => 'File harus berupa gambar.',
            'foto_laporan.max' => 'Ukuran file maksimal 2MB.'
        ];

        if ($isUnggas) {
            $messages['jumlah.max'] = 'Jumlah tidak boleh melebihi populasi saat ini (' . $detailBantuan->populasi_betina_akhir . ').';
            $messages['jumlah.min'] = 'Jumlah minimal 1.';
        } else {
            $messages['jantan.max'] = 'Jumlah jantan tidak boleh melebihi populasi saat ini (' . $detailBantuan->populasi_jantan_akhir . ').';
            $messages['betina.max'] = 'Jumlah betina tidak boleh melebihi populasi saat ini (' . $detailBantuan->populasi_betina_akhir . ').';
        }

        $request->validate($rules, $messages);

        // GANTI VALIDASI TOTAL UNTUK TERNAK BIASA
        if (!$isUnggas && ($request->jantan + $request->betina) == 0) {
            return back()->withErrors(['jantan' => 'Total jumlah jantan dan betina tidak boleh 0.'])->withInput();
        }

        // Upload foto jika ada
        $fotoPath = null;
        if ($request->hasFile('foto_laporan')) {
            $fotoPath = $request->file('foto_laporan')->store('laporan', 'public');
        }

        $dataUpdate = [
            'tgl_kejadian' => $request->tgl_kejadian,
            'keterangan' => $request->keterangan,
            'foto_laporan' => $fotoPath
        ];
    
        if ($isUnggas) {
            if ($request->jenis_laporan === 'produksi_telur') {
                $dataUpdate['jenis_laporan'] = 'lahir';
                $dataUpdate['jantan'] = $request->jumlah;
                $dataUpdate['betina'] = 0;
            } else {
                $dataUpdate['jenis_laporan'] = $request->jenis_laporan;
                $dataUpdate['jantan'] = 0;
                $dataUpdate['betina'] = $request->jumlah;
            }
        } else {
            $dataUpdate['jenis_laporan'] = $request->jenis_laporan;
            $dataUpdate['jantan'] = $request->jantan;
            $dataUpdate['betina'] = $request->betina;
        }
    
        $laporan->update($dataUpdate);
    
        return redirect()->route('peternak.laporan.show', $laporan)
            ->with('success', 'Laporan berhasil diperbarui!');
    }

    public function destroy(Laporan $laporan)
    {
        // Pastikan laporan milik peternak yang login
        if ($laporan->id_peternak !== Auth::user()->peternak->id_peternak) {
            abort(403, 'Akses tidak diizinkan.');
        }

        // Pastikan hanya bisa hapus di hari laporan dibuat
        if ($laporan->tgl_laporan !== now()->toDateString()) {
            return redirect()->route('peternak.laporan.show', $laporan)
                ->with('error', 'Laporan hanya dapat dihapus pada hari laporan dibuat.');
        }

        // Hapus foto jika ada
        if ($laporan->foto_laporan) {
            Storage::disk('public')->delete($laporan->foto_laporan);
        }

        $laporan->delete();

        return redirect()->route('peternak.dashboard')
            ->with('success', 'Laporan berhasil dihapus!');
    }
}