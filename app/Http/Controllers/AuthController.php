<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Cek verifikasi email khusus siswa
            if ($user->role === 'siswa' && !$user->hasVerifiedEmail()) {
                Auth::logout();

                return redirect()->route('verification.notice')
                    ->with('error', 'Akun kamu belum terverifikasi. Silakan cek email.');
            }

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Selamat datang Admin!');
            }

            return redirect()->route('siswa.dashboard')
                ->with('success', 'Login berhasil!');
        }

        return back()->with('error', 'Username atau password salah.');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'username'        => 'required|string|unique:users,username',
            'email'           => 'required|email|unique:users,email',
            'nisn'            => 'required|string|unique:members,nisn',
            'kelas'           => 'required|string',
            'alamat'          => 'required|string',
            'nomor_telepon'   => 'required|string',
            'password'        => 'required|min:6',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'siswa',
        ]);

        Member::create([
            'user_id'        => $user->id,
            'nisn'           => $request->nisn,
            'nama_lengkap'   => $request->name,
            'kelas'          => $request->kelas,
            'alamat'         => $request->alamat,
            'nomor_telepon'  => $request->nomor_telepon,
            'email'          => $request->email,
        ]);

        Auth::login($user);

        $user->sendEmailVerificationNotification();

        return redirect()->route('verification.notice')
            ->with('success', 'Cek email kamu untuk verifikasi akun!');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'Berhasil logout.');
    }
}
