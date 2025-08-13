<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Pengguna;
use App\Models\Peternak;
use App\Models\Kelompok;
use App\Models\AnggotaKelompok;
use App\Models\DetailBantuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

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

        $pengguna = $query->orderBy('nama', 'asc')->paginate(15);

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
        // Validasi dasar
        $basicRules = [
            'role' => 'required|in:admin,petugas,peternak',
        ];

        // Validasi berdasarkan role
        if ($request->role !== 'peternak') {
            $basicRules = array_merge($basicRules, [
                'nama' => 'required|string|max:255',
                'tgl_lahir' => 'required|date',
                'username' => 'required|string|unique:pengguna,username',
                'password' => 'required|string|min:8',
            ]);
        } else {
            // Validasi untuk peternak
            if ($request->kelompok_option === 'existing') {
                $basicRules = array_merge($basicRules, [
                    'id_kelompok' => 'required|exists:kelompok,id_kelompok',
                    'nama' => 'required|string|max:255',
                    'tgl_lahir' => 'required|date',
                    'username' => 'required|string|unique:pengguna,username',
                    'password' => 'required|string|min:8',
                    'jabatan' => 'required|in:sekretaris,bendahara',
                ]);

                $validator = Validator::make($request->all(), $basicRules);

                // Validasi tambahan: hanya ketua yang dibatasi 1 per kelompok
                $validator->after(function ($validator) use ($request) {
                    if ($request->jabatan === 'ketua') {
                        $exists = Peternak::where('id_kelompok', $request->id_kelompok)
                            ->where('jabatan', 'ketua')
                            ->exists();

                        if ($exists) {
                            $validator->errors()->add('jabatan', 'Kelompok ini sudah memiliki ketua.');
                        }
                    }
                });

                $validator->validate();
            } else if ($request->kelompok_option === 'new') {
                // Validasi untuk kelompok baru
                $basicRules = array_merge($basicRules, [
                    'nama_kelompok' => 'required|string|max:255',
                    'kecamatan' => 'required|string|max:255',
                    'desa' => 'required|string|max:255',
                    'alamat' => 'required|string|max:255',
                    'sk_pembentukan' => 'required|string|max:255',
                    'tgl_pembentukan' => 'required|date',
                    'tahun_anggaran' => 'required|integer',
                    'sumber_dana' => 'required|string|max:255',
                    'jenis_ternak' => 'required|string',
                ]);

                // Validasi populasi berdasarkan jenis ternak
                if ($request->jenis_ternak === 'unggas_petelur') {
                    $basicRules['populasi_awal'] = 'required|integer|min:0';
                } else {
                    $basicRules['populasi_awal_jantan'] = 'required|integer|min:0';
                    $basicRules['populasi_awal_betina'] = 'required|integer|min:0';
                }

                // Validasi untuk 3 peternak
                for ($i = 0; $i < 3; $i++) {
                    $basicRules["peternak_{$i}_nama"] = 'required|string|max:255';
                    $basicRules["peternak_{$i}_tgl_lahir"] = 'required|date';
                    $basicRules["peternak_{$i}_username"] = 'required|string|unique:pengguna,username';
                    $basicRules["peternak_{$i}_password"] = 'required|string|min:8';
                }
            }
        }

        $validator = Validator::make($request->all(), $basicRules);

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
        if ($request->has('nama_anggota') && is_array($request->nama_anggota)) {
            foreach ($request->nama_anggota as $nama_anggota) {
                if (!empty(trim($nama_anggota))) {
                    AnggotaKelompok::create([
                        'id_kelompok' => $kelompok->id_kelompok,
                        'nama_anggota' => trim($nama_anggota),
                    ]);
                }
            }
        }

        // Buat detail bantuan
        $populasi_awal_jantan = 0;
        $populasi_awal_betina = 0;

        if ($request->jenis_ternak === 'unggas_petelur') {
            $populasi_awal_betina = (int) $request->populasi_awal ?: 0;
        } else {
            $populasi_awal_jantan = (int) $request->populasi_awal_jantan ?: 0;
            $populasi_awal_betina = (int) $request->populasi_awal_betina ?: 0;
        }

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
        ]);
    }
}