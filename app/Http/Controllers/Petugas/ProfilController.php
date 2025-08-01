<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function profil()
    {
        $petugas = Auth::user();
        return view('petugas.profil', compact('petugas'));
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tgl_lahir' => 'nullable|date|before:today',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $petugas = Auth::user();
        
        $petugas->nama = $request->nama;
        $petugas->tgl_lahir = $request->tgl_lahir;

        // Handle foto upload
        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($petugas->foto) {
                Storage::disk('public')->delete($petugas->foto);
            }
            
            $fotoPath = $request->file('foto')->store('foto_profil', 'public');
            $petugas->foto = $fotoPath;
        }

        $petugas->save();

        return redirect()->route('petugas.profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $petugas = Auth::user();

        // Check current password
        if (!Hash::check($request->current_password, $petugas->password)) {
            return redirect()->route('petugas.profil')->with('error', 'Password lama tidak benar.');
        }

        $petugas->password = Hash::make($request->password);
        $petugas->save();

        return redirect()->route('petugas.profil')->with('success', 'Password berhasil diperbarui.');
    }
}