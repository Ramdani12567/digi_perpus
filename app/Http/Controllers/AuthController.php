<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // =========================
    // VIEW
    // =========================
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // =========================
    // LOGIN
    // =========================
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Selamat datang Admin!');
            }

            return redirect()->route('siswa.dashboard')
                ->with('success', 'Login berhasil!');
        }

        return back()->with('error', 'Username atau password salah.');
    }

    // =========================
    // REGISTER
    // =========================
    public function register(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'username'        => 'required|string|unique:users,username',
            'nisn'            => 'required|string|unique:members,nisn',
            'kelas'           => 'required|string',
            'alamat'          => 'required|string',
            'nomor_telepon'   => 'required|string',
            'email'           => 'required|email|unique:members,email',
            'password'        => 'required|min:6',
        ]);

        // Buat user
        $user = User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => 'siswa',
        ]);

        // Buat member (WAJIB sesuai migration)
        Member::create([
            'user_id'        => $user->id,
            'nisn'           => $request->nisn,
            'nama_lengkap'   => $request->name,
            'kelas'          => $request->kelas,
            'alamat'         => $request->alamat,
            'nomor_telepon'  => $request->nomor_telepon,
            'email'          => $request->email,
        ]);

        // Auto login
        Auth::login($user);

        return redirect()->route('siswa.dashboard')
            ->with('success', 'Registrasi berhasil!');
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}