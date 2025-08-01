<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\Peternak;
use App\Models\Kelompok;
use App\Models\AnggotaKelompok;
use App\Models\DetailBantuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ManajerAkunController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengguna::with(['peternak.kelompok'])
            ->select('pengguna.*');

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%")
                  ->orWhere('username', 'LIKE', "%{$search}%")
                  ->orWhere('role', 'LIKE', "%{$search}%")
                  ->orWhereHas('peternak', function ($pq) use ($search) {
                      $pq->where('jabatan', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('peternak.kelompok', function ($kq) use ($search) {
                      $kq->where('nama_kelompok', 'LIKE', "%{$search}%");
                  });
            });
        }

        $pengguna = $query->orderBy('nama', 'asc')->paginate(25);

        return view('admin.manajer-akun.index', compact('pengguna'));
    }

    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $pengguna = Pengguna::findOrFail($id);
                
                // Hapus data peternak jika ada
                if ($pengguna->peternak) {
                    $pengguna->peternak->delete();
                }
                
                // Hapus foto jika ada
                if ($pengguna->foto && file_exists(public_path('storage/' . $pengguna->foto))) {
                    unlink(public_path('storage/' . $pengguna->foto));
                }
                
                $pengguna->delete();
            });

            return response()->json([
                'success' => true,
                'message' => 'Akun berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus akun: ' . $e->getMessage()
            ], 500);
        }
    }

    public function create()
    {
        $kelompok = Kelompok::all();
        return view('admin.manajer-akun.create', compact('kelompok'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'role' => 'required|in:admin,petugas,peternak',
            'nama' => 'required|string|max:255',
            'tgl_lahir' => 'required|date',
            'username' => 'required|string|unique:pengguna,username',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            if ($request->role !== 'peternak') {
                // Buat akun non-peternak
                Pengguna::create([
                    'nama' => $request->nama,
                    'tgl_lahir' => $request->tgl_lahir,
                    'username' => $request->username,
                    'password' => Hash::make($request->password),
                    'role' => $request->role,
                ]);
            } else {
                if ($request->kelompok_option === 'existing') {
                    // Tambah peternak ke kelompok existing
                    $pengguna = Pengguna::create([
                        'nama' => $request->nama,
                        'tgl_lahir' => $request->tgl_lahir,
                        'username' => $request->username,
                        'password' => Hash::make($request->password),
                        'role' => 'peternak',
                    ]);

                    Peternak::create([
                        'id_pengguna' => $pengguna->id_pengguna,
                        'id_kelompok' => $request->id_kelompok,
                        'jabatan' => $request->jabatan,
                    ]);
                } else {
                    // Buat kelompok baru dengan 3 peternak
                    $this->createNewGroup($request);
                }
            }

            DB::commit();
            return redirect()->route('admin.manajer-akun.index')->with('success', 'Akun berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    private function createNewGroup($request)
    {
        // Buat kelompok
        $kelompok = Kelompok::create([
            'nama_kelompok' => $request->nama_kelompok,
            'kecamatan' => $request->kecamatan,
            'desa' => $request->desa,
            'alamat' => $request->alamat,
            'sk_pembentukan' => $request->sk_pembentukan,
            'tgl_pembentukan' => $request->tgl_pembentukan,
        ]);

        // Buat 3 peternak
        $jabatan = ['ketua', 'sekretaris', 'bendahara'];
        for ($i = 0; $i < 3; $i++) {
            $pengguna = Pengguna::create([
                'nama' => $request->input("peternak_{$i}_nama"),
                'tgl_lahir' => $request->input("peternak_{$i}_tgl_lahir"),
                'username' => $request->input("peternak_{$i}_username"),
                'password' => Hash::make($request->input("peternak_{$i}_password")),
                'role' => 'peternak',
            ]);

            Peternak::create([
                'id_pengguna' => $pengguna->id_pengguna,
                'id_kelompok' => $kelompok->id_kelompok,
                'jabatan' => $jabatan[$i],
            ]);
        }

        // Buat anggota kelompok
        if ($request->has('nama_anggota')) {
            foreach ($request->nama_anggota as $nama_anggota) {
                if (!empty($nama_anggota)) {
                    AnggotaKelompok::create([
                        'id_kelompok' => $kelompok->id_kelompok,
                        'nama_anggota' => $nama_anggota,
                    ]);
                }
            }
        }

        // Buat detail bantuan
        $populasi_awal_jantan = $request->jenis_ternak === 'unggas_petelur' ? 0 : $request->populasi_awal_jantan;
        $populasi_awal_betina = $request->jenis_ternak === 'unggas_petelur' ? $request->populasi_awal : $request->populasi_awal_betina;
        $total_populasi_awal = $populasi_awal_jantan + $populasi_awal_betina;

        DetailBantuan::create([
            'id_kelompok' => $kelompok->id_kelompok,
            'tahun_anggaran' => $request->tahun_anggaran,
            'sumber_dana' => $request->sumber_dana,
            'nomor_proposal' => $request->nomor_proposal,
            'tgl_proposal' => $request->tgl_proposal,
            'nphd' => $request->nphd,
            'nomor_nphd' => $request->nomor_nphd,
            'nomor_ba_serah_terima' => $request->nomor_ba_serah_terima,
            'tgl_ba_serah_terima' => $request->tgl_ba_serah_terima,
            'jenis_ternak' => $request->jenis_ternak,
            'populasi_awal_jantan' => $populasi_awal_jantan,
            'populasi_awal_betina' => $populasi_awal_betina,
            'total_populasi_awal' => $total_populasi_awal,
            'populasi_akhir_jantan' => $populasi_awal_jantan,
            'populasi_akhir_betina' => $populasi_awal_betina,
            'total_populasi_akhir' => $total_populasi_awal,
        ]);
    }
}