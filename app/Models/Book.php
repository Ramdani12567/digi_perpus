<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
     protected $fillable = ['judul', 'genre', 'penulis', 'stok', 'harga_buku','image'];

     public function getGambarUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : 'https://ui-avatars.com/api/?name=' . urlencode($this->judul) . '&background=F3F4F6&color=9CA3AF&size=128';
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
}
