<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    // ==============================
    // LIST DATA
    // ==============================
    public function index()
    {
        $members = Member::with('user')->latest()->get();
        return view('admin.members.index', compact('members'));
    }

    // ==============================
    // FORM CREATE
    // ==============================
    public function create()
    {
        return view('admin.members.create');
    }

    // ==============================
    // STORE (BUAT AKUN SISWA)
    // ==============================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
            'nisn' => 'required|unique:members',
            'nama_lengkap' => 'required',
            'kelas' => 'required',
            'alamat' => 'required',
            'nomor_telepon' => 'nullable',
            'email' => 'nullable|email|unique:members',
        ]);

        // Buat akun login
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
        ]);

        // Buat data member
        Member::create([
            'user_id' => $user->id,
            'nisn' => $request->nisn,
            'nama_lengkap' => $request->nama_lengkap,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'nomor_telepon' => $request->nomor_telepon,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.members.index')
            ->with('success', 'Akun siswa berhasil dibuat!');
    }

    // ==============================
    // EDIT
    // ==============================
    public function edit(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    // ==============================
    // UPDATE
    // ==============================
    public function update(Request $request, Member $member)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nisn' => 'required|unique:members,nisn,' . $member->id,
            'nama_lengkap' => 'required',
            'kelas' => 'required',
            'alamat' => 'required',
            'nomor_telepon' => 'nullable',
            'email' => 'nullable|email|unique:members,email,' . $member->id,
        ]);

        // Update user
        $member->user->update([
            'name' => $request->name,
        ]);

        // Update member
        $member->update([
            'nisn' => $request->nisn,
            'nama_lengkap' => $request->nama_lengkap,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'nomor_telepon' => $request->nomor_telepon,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.members.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    // ==============================
    // RESET PASSWORD
    // ==============================
    public function resetPassword(User $user)
    {
        $user->update([
            'password' => Hash::make('123456')
        ]);

        return back()->with('success', 'Password berhasil direset ke: 123456');
    }

    // ==============================
    // DELETE
    // ==============================
    public function destroy(Member $member)
    {
        $user = $member->user;

        $member->delete();
        $user->delete();

        return back()->with('success', 'Anggota berhasil dihapus.');
    }

    // ==============================
    // PROFILE SISWA
    // ==============================
    public function profile()
    {
        $user = auth()->user();
        return view('siswa.profile', compact('user'));
    }
}