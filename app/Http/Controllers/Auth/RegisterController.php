<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        // ✅ VALIDASI
        $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
            'nisn' => 'required|unique:members',
            'email' => 'required|email|unique:members',
            'nama_lengkap' => 'required',
            'kelas' => 'required',
        ]);

        // ✅ BUAT USER
        $user = User::create([
            'name' => $request->nama_lengkap,
            'username' => $request->username,
            'password' => Hash::make($request->password), // FIX
            'role' => 'siswa',
        ]);

        // ✅ BUAT MEMBER (RELASI)
        $user->member()->create([
            'nisn' => $request->nisn,
            'nama_lengkap' => $request->nama_lengkap,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'nomor_telepon' => $request->nomor_telepon,
            'email' => $request->email,
        ]);

        // ✅ EMAIL VERIFICATION (OPTIONAL)
        if (method_exists($user, 'sendEmailVerificationNotification')) {
            $user->sendEmailVerificationNotification();
        }

        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}