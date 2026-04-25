<?php

namespace App\Models;

use App\Models\User;
use App\Models\Loan;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Fillable
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'user_id',
        'nisn',
        'nama_lengkap',
        'kelas',
        'alamat',
        'nomor_telepon',
        'email',
        'email_verified_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relation : User
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relation : Loans
    |--------------------------------------------------------------------------
    */

    public function loans()
    {
        return $this->hasMany(
            Loan::class,
            'user_id',
            'user_id'
        );
    }
}