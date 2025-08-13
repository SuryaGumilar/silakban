<?php

namespace App\Http\Controllers;

use App\Models\Kelompok;
use App\Models\AnggotaKelompok;
use App\Models\DetailBantuan;
use App\Models\Laporan;        // Tambahan
use App\Models\Peternak;       // Tambahan  
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KelompokController extends Controller
{
    public function index(Request $request)
    {
        $query = Kelompok::query();
        
        // Filter berdasarkan parameter pencarian tunggal
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('nama_kelompok', 'LIKE', '%' . $searchTerm . '%')
                ->orWhere('alamat', 'LIKE', '%' . $searchTerm . '%')
                ->orWhere('desa', 'LIKE', '%' . $searchTerm . '%')
                ->orWhere('kecamatan', 'LIKE', '%' . $searchTerm . '%');
            });
        }
        
        // Urutkan berdasarkan created_at dan tambahkan pagination
        $kelompoks = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Append query parameters untuk pagination
        $kelompoks->appends(request()->query());
        
        return view('kelompok.index', compact('kelompoks'));
    }

    public function show($id)
    {
        $kelompok = Kelompok::with(['peternak.pengguna', 'anggotaKelompok', 'detailBantuan'])
                           ->findOrFail($id);
        
        $tahunAnggarans = $kelompok->detailBantuan->pluck('tahun_anggaran')->unique()->sortDesc();
        $selectedYear = $tahunAnggarans->first();
        
        $detailBantuan = null;
        if ($selectedYear) {
            $detailBantuan = $kelompok->detailBantuan->where('tahun_anggaran', $selectedYear)->first();
        }

        return view('kelompok.show', compact('kelompok', 'tahunAnggarans', 'selectedYear', 'detailBantuan'));
    }

    public function getDetailBantuan(Request $request, $id)
    {
        $kelompok = Kelompok::findOrFail($id);
        $detailBantuan = $kelompok->detailBantuan()
                                 ->where('tahun_anggaran', $request->tahun_anggaran)
                                 ->first();
        
        return response()->json($detailBantuan);
    }

    public function edit($id)
    {
        $kelompok = Kelompok::with(['peternak.pengguna', 'anggotaKelompok', 'detailBantuan'])
                        ->findOrFail($id);
        
        $tahunAnggarans = $kelompok->detailBantuan->pluck('tahun_anggaran')->unique()->sortDesc();
        $selectedYear = $tahunAnggarans->first();
        
        $detailBantuan = null;
        if ($selectedYear) {
            $detailBantuan = $kelompok->detailBantuan->where('tahun_anggaran', $selectedYear)->first();
        }

        // Ambil semua tahun anggaran yang sudah ada untuk validasi
        $existingYears = $kelompok->detailBantuan->pluck('tahun_anggaran')->toArray();

        return view('kelompok.edit', compact('kelompok', 'detailBantuan', 'existingYears'));
    }

    public function update(Request $request, $id)
    {
        $kelompok = Kelompok::findOrFail($id);
        
        $request->validate([
            'nama_kelompok' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'desa' => 'required|string|max:255',
            'alamat' => 'required|string',
            'sk_pembentukan' => 'required|string|max:255',
            'tgl_pembentukan' => 'required|date',
            
            // Validasi detail bantuan
            'tahun_anggaran' => [
                'required',
                'integer',
                'min:2000',
                'max:' . (date('Y') + 5),
                function ($attribute, $value, $fail) use ($kelompok, $request) {
                    // Cek apakah tahun anggaran sudah ada untuk kelompok ini (kecuali yang sedang diedit)
                    $existingDetail = $kelompok->detailBantuan()
                        ->where('tahun_anggaran', $value);
                    
                    // Jika ada id_detail_bantuan yang sedang diedit, exclude dari pengecekan
                    if ($request->has('id_detail_bantuan')) {
                        $existingDetail = $existingDetail->where('id_detail_bantuan', '!=', $request->id_detail_bantuan);
                    }
                    
                    if ($existingDetail->exists()) {
                        $fail('Tahun anggaran sudah ada untuk kelompok ini.');
                    }
                },
            ],
            'sumber_dana' => 'required|string|max:255',
            'nomor_proposal' => 'required|string|max:255',
            'tgl_proposal' => 'required|date',
            'nphd' => 'required|string|max:255',
            'nomor_nphd' => 'required|string|max:255',
            'nomor_ba_serah_terima' => 'required|string|max:255',
            'tgl_ba_serah_terima' => 'required|date',
        ]);

        DB::transaction(function () use ($request, $id) {
            $kelompok = Kelompok::findOrFail($id);
            
            // Update data kelompok
            $kelompok->update($request->only([
                'nama_kelompok', 'kecamatan', 'desa', 'alamat', 'sk_pembentukan', 'tgl_pembentukan'
            ]));

            // Update atau create detail bantuan
            if ($request->has('id_detail_bantuan') && !empty($request->id_detail_bantuan)) {
                // Update existing detail bantuan
                $detailBantuan = DetailBantuan::findOrFail($request->id_detail_bantuan);
                $detailBantuan->update([
                    'tahun_anggaran' => $request->tahun_anggaran,
                    'sumber_dana' => $request->sumber_dana,
                    'nomor_proposal' => $request->nomor_proposal,
                    'tgl_proposal' => $request->tgl_proposal,
                    'nphd' => $request->nphd,
                    'nomor_nphd' => $request->nomor_nphd,
                    'nomor_ba_serah_terima' => $request->nomor_ba_serah_terima,
                    'tgl_ba_serah_terima' => $request->tgl_ba_serah_terima,
                ]);
            } else {
                // Create new detail bantuan
                DetailBantuan::create([
                    'id_kelompok' => $id,
                    'tahun_anggaran' => $request->tahun_anggaran,
                    'sumber_dana' => $request->sumber_dana,
                    'nomor_proposal' => $request->nomor_proposal,
                    'tgl_proposal' => $request->tgl_proposal,
                    'nphd' => $request->nphd,
                    'nomor_nphd' => $request->nomor_nphd,
                    'nomor_ba_serah_terima' => $request->nomor_ba_serah_terima,
                    'tgl_ba_serah_terima' => $request->tgl_ba_serah_terima,
                    // Set default values untuk field yang tidak diedit
                    'jenis_ternak' => 'sapi', // atau sesuai default yang diinginkan
                    'populasi_awal_jantan' => 0,
                    'populasi_awal_betina' => 0,
                    'total_populasi_awal' => 0,
                ]);
            }

            // Update anggota kelompok
            if ($request->has('anggota_baru')) {
                foreach ($request->anggota_baru as $nama) {
                    if (!empty($nama)) {
                        AnggotaKelompok::create([
                            'id_kelompok' => $id,
                            'nama_anggota' => $nama
                        ]);
                    }
                }
            }
        });

        return redirect()->route('kelompok.show', $id)->with('success', 'Data kelompok berhasil diperbarui');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $kelompok = Kelompok::findOrFail($id);
            
            // 1. Hapus laporan yang terkait dengan detail_bantuan dari kelompok ini
            $detailBantuanIds = DetailBantuan::where('id_kelompok', $id)->pluck('id_kelompok');
            if ($detailBantuanIds->isNotEmpty()) {
                Laporan::whereIn('id_detail_bantuan', $detailBantuanIds)->delete();
            }
            
            // 2. Hapus detail_bantuan yang terkait dengan kelompok ini
            DetailBantuan::where('id_kelompok', $id)->delete();
            
            // 3. Hapus pengguna yang terkait dengan peternak dari kelompok ini
            $peternakUserIds = Peternak::where('id_kelompok', $id)->pluck('id_pengguna');
            if ($peternakUserIds->isNotEmpty()) {
                Pengguna::whereIn('id_pengguna', $peternakUserIds)->delete();
            }
            
            // 4. Hapus peternak yang terkait dengan kelompok ini
            Peternak::where('id_kelompok', $id)->delete();
            
            // 5. Hapus anggota_kelompok yang terkait dengan kelompok ini
            AnggotaKelompok::where('id_kelompok', $id)->delete();
            
            // 6. Hapus kelompok itu sendiri
            $kelompok->delete();
        });

        return redirect()->route('kelompok.index')->with('success', 'Kelompok dan semua data terkait berhasil dihapus');
    }

    public function deleteAnggota($id)
    {
        $anggota = AnggotaKelompok::findOrFail($id);
        $kelompokId = $anggota->id_kelompok;
        $anggota->delete();

        return redirect()->route('kelompok.edit', $kelompokId)->with('success', 'Anggota berhasil dihapus');
    }

    public function createTahunAnggaran($id)
    {
        $kelompok = Kelompok::findOrFail($id);
        $existingYears = $kelompok->detailBantuan->pluck('tahun_anggaran')->toArray();
        
        return view('kelompok.create-tahun-anggaran', compact('kelompok', 'existingYears'));
    }

    public function storeTahunAnggaran(Request $request, $id)
    {
        $kelompok = Kelompok::findOrFail($id);
        
        $request->validate([
            'tahun_anggaran' => [
                'required',
                'integer',
                'min:2000',
                'max:' . (date('Y') + 10),
                function ($attribute, $value, $fail) use ($kelompok) {
                    if ($kelompok->detailBantuan()->where('tahun_anggaran', $value)->exists()) {
                        $fail('Tahun anggaran sudah ada untuk kelompok ini.');
                    }
                },
            ],
            'sumber_dana' => 'required|string|max:255',
            'nomor_proposal' => 'required|string|max:255',
            'tgl_proposal' => 'required|date',
            'nphd' => 'required|string|max:255',
            'nomor_nphd' => 'required|string|max:255',
            'nomor_ba_serah_terima' => 'required|string|max:255',
            'tgl_ba_serah_terima' => 'required|date',
            'jenis_ternak' => 'required|in:sapi,sapi_perah,kerbau,domba,kambing,unggas_petelur',
            'populasi_awal_jantan' => 'required_unless:jenis_ternak,unggas_petelur|integer|min:0',
            'populasi_awal_betina' => 'required|integer|min:0',
        ]);

        $data = $request->all();
        $data['id_kelompok'] = $id;
        
        if ($request->jenis_ternak === 'unggas_petelur') {
            $data['populasi_awal_jantan'] = 0;
            $data['total_populasi_awal'] = $data['populasi_awal_betina'];
        } else {
            $data['total_populasi_awal'] = $data['populasi_awal_jantan'] + $data['populasi_awal_betina'];
        }

        DetailBantuan::create($data);

        return redirect()->route('kelompok.show', $id)->with('success', 'Tahun anggaran baru berhasil ditambahkan');
    }
}