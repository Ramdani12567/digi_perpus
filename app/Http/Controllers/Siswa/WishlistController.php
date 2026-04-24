<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())
            ->with('book')
            ->latest()
            ->get();

        return view('siswa.wishlist.index', compact('wishlists'));
    }

    /**
     * Toggle: kalau sudah ada → hapus, belum ada → tambah
     */
    public function store(Book $book)
    {
        $existing = Wishlist::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('info', 'Buku dihapus dari wishlist.');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
        ]);

        return back()->with('success', 'Buku ditambahkan ke wishlist! ❤️');
    }

    /**
     * Hapus dari halaman wishlist pakai book_id
     */
    public function destroy(Book $book)
    {
        Wishlist::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->delete();

        return back()->with('info', 'Buku dihapus dari wishlist.');
    }
}