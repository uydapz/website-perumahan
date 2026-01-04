<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Exceptions\Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UbahProfileController extends Controller
{
    public function __construct()
    {
        app()->setLocale('id');
    }

    public function index()
    {
        return view('components.pages.ubah-profile', [
            'title' => 'Ubah Profile',
        ]);
    }

    public function update(Request $request, $id)
    {
        try {
            $data = $request->validate([
                'nik' => 'nullable|numeric|digits:16',
                'nama' => 'nullable',
                'email' => 'nullable|email',
                'telepon' => 'nullable|max:13',
                'username' => 'nullable',
                'password' => 'nullable|min:6',
                'oldImage' => 'nullable',
                // 'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            $user = User::find($id);

            if (!$user) {
                $msg = 'User tidak ditemukan!';
                return redirect()->back()->with('error', $msg);
            }

            // Hanya perbarui data sesuai input
            $user->nik = $data['nik'] ?? $user->nik;
            $user->nama = $data['nama'] ?? $user->nama;
            $user->email = $data['email'] ?? $user->email;
            $user->telepon = $data['telepon'] ?? $user->telepon;
            $user->username = $data['username'] ?? $user->username;

            // Enkripsi dan perbarui password jika ada input password baru
            if (isset($data['password']) && !empty($data['password'])) {
                $hashedPassword = bcrypt($data['password']);
                $user->password = $hashedPassword;
            }

            if ($request->hasFile('foto')) {
                if ($data['oldImage']) {
                    Storage::delete($data['oldImage']);
                }
    
                // Simpan foto baru
                $fotoPath = $request->file('foto')->store('public/foto_profil');
                $user->foto = str_replace('public/', '', $fotoPath);
            }

            $user->save(); // Simpan perubahan pada model User

            $msg = 'Profil telah diperbarui!';
            return redirect()->back()->with('success', $msg);
        } catch (Exception $ex) {
            $msg = $ex->getMessage;
            if (isset($ex->errorInfo[2])) {
                $msg = $ex->errorInfo[2];
            }

            return redirect()->back()->with('error', $msg);
        }
    }
}
