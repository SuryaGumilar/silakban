<?php

namespace App\Http\Controllers\Admin;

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
        $admin = Auth::user();
        return view('admin.profil', compact('admin'));
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tgl_lahir' => 'nullable|date|before:today',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $admin = Auth::user();
        
        $admin->nama = $request->nama;
        $admin->tgl_lahir = $request->tgl_lahir;

        // Handle foto upload
        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($admin->foto) {
                Storage::disk('public')->delete($admin->foto);
            }
            
            $fotoPath = $request->file('foto')->store('foto_profil', 'public');
            $admin->foto = $fotoPath;
        }

        $admin->save();

        return redirect()->route('admin.profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $admin = Auth::user();

        // Check current password
        if (!Hash::check($request->current_password, $admin->password)) {
            return redirect()->route('admin.profil')->with('error', 'Password lama tidak benar.');
        }

        $admin->password = Hash::make($request->password);
        $admin->save();

        return redirect()->route('admin.profil')->with('success', 'Password berhasil diperbarui.');
    }
}