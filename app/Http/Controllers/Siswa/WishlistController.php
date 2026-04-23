<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())->with('book')->get();
        return view('siswa.wishlist', compact('wishlists'));
    }

    public function store(Book $book)
    {
        // Cek apakah sudah ada di wishlist
        $exists = Wishlist::where('user_id', Auth::id())->where('book_id', $book->id)->exists();

        if (!$exists) {
            Wishlist::create([
                'user_id' => Auth::id(),
                'book_id' => $book->id
            ]);
            return back()->with('success', 'Buku ditambahkan ke wishlist.');
        }

        return back()->with('error', 'Buku sudah ada di wishlist kamu.');
    }

    public function destroy($id)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())->where('id', $id)->firstOrFail();
        $wishlist->delete();

        return back()->with('success', 'Berhasil menghapus dari wishlist.');
    }
}