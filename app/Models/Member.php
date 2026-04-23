<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'user_id', 
        'nisn', 
        'nama_lengkap', 
        'kelas', 
        'alamat', 
        'nomor_telepon', 
        'email', 
        'email_verified_at'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class, 'user_id', 'user_id');
    }
}
