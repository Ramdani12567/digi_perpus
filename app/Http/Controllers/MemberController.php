<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Member;
use App\Models\Loan;
use App\Models\Wishlist;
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

        /*
        |--------------------------------------------------------------------------
        | Buat akun login
        |--------------------------------------------------------------------------
        */

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Buat data member
        |--------------------------------------------------------------------------
        */

        Member::create([
            'user_id' => $user->id,
            'nisn' => $request->nisn,
            'nama_lengkap' => $request->nama_lengkap,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'nomor_telepon' => $request->nomor_telepon,
            'email' => $request->email,
        ]);

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Akun siswa berhasil dibuat!');
    }

    // ==============================
    // FORM EDIT
    // ==============================
    public function edit(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    // ==============================
    // UPDATE DATA MEMBER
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

        /*
        |--------------------------------------------------------------------------
        | Update user
        |--------------------------------------------------------------------------
        */

        $member->user->update([
            'name' => $request->name,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Update member
        |--------------------------------------------------------------------------
        */

        $member->update([
            'nisn' => $request->nisn,
            'nama_lengkap' => $request->nama_lengkap,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'nomor_telepon' => $request->nomor_telepon,
            'email' => $request->email,
        ]);

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    // ==============================
    // RESET PASSWORD
    // ==============================
    public function resetPassword(User $user)
    {
        $user->update([
            'password' => Hash::make('123456'),
        ]);

        return back()->with(
            'success',
            'Password berhasil direset ke: 123456'
        );
    }

    // ==============================
    // DELETE MEMBER
    // ==============================
    public function destroy(Member $member)
    {
        $user = $member->user;

        $member->delete();
        $user->delete();

        return back()->with(
            'success',
            'Anggota berhasil dihapus.'
        );
    }

    // ==============================
    // PROFILE SISWA
    // ==============================
    public function profile()
    {
        $user = auth()->user();

        $total_pinjaman = Loan::where('user_id', $user->id)->count();

        $wishlist_count = Wishlist::where('user_id', $user->id)->count();

        $total_denda = Loan::where('user_id', $user->id)
            ->sum('total_denda');

        return view('siswa.profile', compact(
            'user',
            'total_pinjaman',
            'wishlist_count',
            'total_denda'
        ));
    }

    // ==============================
    // UPDATE PROFILE SISWA
    // ==============================
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|min:6|confirmed',
            'foto_profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'name' => $request->name,
        ];

        /*
        |--------------------------------------------------------------------------
        | Update password jika diisi
        |--------------------------------------------------------------------------
        */

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        /*
        |--------------------------------------------------------------------------
        | Upload foto profile
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('foto_profile')) {
            $path = $request->file('foto_profile')
                ->store('profiles', 'public');

            $data['foto_profile'] = $path;
        }

        $user->update($data);

        return back()->with(
            'success',
            'Profil berhasil diperbarui'
        );
    }
}