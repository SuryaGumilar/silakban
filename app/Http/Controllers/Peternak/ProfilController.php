<?php

namespace App\Http\Controllers\Peternak;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\AnggotaKelompok;
use App\Models\Peternak;

class ProfilController extends Controller
{
    public function saya()
    {
        $peternak = Auth::user()->peternak;
        return view('peternak.profil.saya', compact('peternak'));
    }
    
    public function kelompok()
    {
        $peternak = Auth::user()->peternak;
        $kelompok = $peternak->kelompok;
        $anggotaKelompok = $kelompok->anggotaKelompok;
        $detailBantuan = $kelompok->detailBantuan()->latest('created_at')->first(); 
    
        $pengurus = Peternak::where('id_kelompok', $kelompok->id_kelompok)
                ->whereIn('jabatan', ['ketua', 'sekretaris', 'bendahara'])
                ->join('pengguna', 'peternak.id_pengguna', '=', 'pengguna.id_pengguna')
                ->select('peternak.jabatan', 'pengguna.nama')
                ->get()
                ->keyBy('jabatan');

        return view('peternak.profil.kelompok', compact('kelompok', 'anggotaKelompok', 'detailBantuan', 'pengurus'));
    }
    
    public function updateProfil(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tgl_lahir' => 'nullable|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto_ktp' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        $user = Auth::user();
        $peternak = $user->peternak;
        
        // Update user data
        $user->nama = $request->nama;
        $user->tgl_lahir = $request->tgl_lahir;
        
        // Handle foto upload
        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }
            $user->foto = $request->file('foto')->store('foto_profil', 'public');
        }
        
        $user->save();
        
        // Handle foto KTP upload
        if ($request->hasFile('foto_ktp')) {
            if ($peternak->foto_ktp) {
                Storage::disk('public')->delete($peternak->foto_ktp);
            }
            $peternak->foto_ktp = $request->file('foto_ktp')->store('ktp', 'public');
            $peternak->save();
        }
        
        return redirect()->back()->with('success', 'Profil berhasil diperbarui');
    }
    
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed'
        ]);
        
        $user = Auth::user();
        
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'Password lama tidak benar');
        }
        
        $user->password = Hash::make($request->password);
        $user->save();
        
        return redirect()->back()->with('success', 'Password berhasil diubah');
    }
    
    public function updateKelompok(Request $request)
    {
        try {
            $request->validate([
                'kecamatan' => 'required|string|max:255',
                'desa' => 'required|string|max:255',
                'alamat' => 'required|string',
                'sk_pembentukan' => 'required|string|max:255',
                'tgl_pembentukan' => 'required|date'
            ]);
            
            // Debug request
            \Log::info('Update kelompok request:', $request->all());
            
            $kelompok = Auth::user()->peternak->kelompok;
            $kelompok->update($request->all());
            
            // Cek apakah request AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Informasi kelompok berhasil diperbarui'
                ]);
            }
            
            return redirect()->back()->with('success', 'Informasi kelompok berhasil diperbarui');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal: ' . implode(', ', $e->validator->errors()->all())
                ], 422);
            }
            
            return redirect()->back()->withErrors($e->validator)->withInput();
            
        } catch (\Exception $e) {
            \Log::error('Error updating kelompok:', ['error' => $e->getMessage()]);
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui kelompok: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Gagal memperbarui kelompok: ' . $e->getMessage());
        }
    }
    
    public function storeAnggota(Request $request)
    {
        try {
            $request->validate([
                'nama_anggota' => 'required|string|max:255'
            ]);

            // Debug request
            \Log::info('Store anggota request:', $request->all());
            
            $kelompok = Auth::user()->peternak->kelompok;
            
            AnggotaKelompok::create([
                'id_kelompok' => $kelompok->id_kelompok,
                'nama_anggota' => $request->nama_anggota
            ]);
            
            // Cek apakah request AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Anggota berhasil ditambahkan'
                ]);
            }
            
            return redirect()->back()->with('success', 'Anggota berhasil ditambahkan');
            
        } catch (\Exception $e) {
            \Log::error('Error storing anggota:', ['error' => $e->getMessage()]);
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menambahkan anggota: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Gagal menambahkan anggota: ' . $e->getMessage());
        }
    }
    
    public function destroyAnggota($id)
    {
        $anggota = AnggotaKelompok::findOrFail($id);
        $anggota->delete();
        
        return redirect()->back()->with('success', 'Anggota berhasil dihapus');
    }
}