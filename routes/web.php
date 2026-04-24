<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\LoanController as AdminLoan;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Siswa\WishlistController;
use App\Http\Controllers\Siswa\LoanController as SiswaLoan;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(
            auth()->user()->role === 'admin'
                ? 'admin.dashboard'
                : 'siswa.dashboard'
        );
    }

    return view('landing');
})->name('landing');


/*
|--------------------------------------------------------------------------
| GUEST
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | Dashboard
            |--------------------------------------------------------------------------
            */

            Route::get('/dashboard', [AdminDashboard::class, 'index'])
                ->name('dashboard');


            /*
            |--------------------------------------------------------------------------
            | Books & Members
            |--------------------------------------------------------------------------
            */

            Route::resource('books', BookController::class);
            Route::resource('members', MemberController::class);

            Route::post(
                '/members/{user}/reset-password',
                [MemberController::class, 'resetPassword']
            )->name('members.reset');


            /*
            |--------------------------------------------------------------------------
            | Transaksi
            |--------------------------------------------------------------------------
            */

            Route::prefix('transaksi')
                ->name('transaksi.')
                ->group(function () {

                    Route::get('/', [AdminLoan::class, 'index'])
                        ->name('index');

                    Route::post('/{loan}/approve', [AdminLoan::class, 'approve'])
                        ->name('approve');

                    Route::post('/{loan}/reject', [AdminLoan::class, 'reject'])
                        ->name('reject');

                    Route::patch('/{loan}/kembali', [AdminLoan::class, 'validasiPengembalian'])
                        ->name('kembali');
                });

            Route::get('/export-excel', [AdminLoan::class, 'exportExcel'])
                ->name('export');
        });


    /*
    |--------------------------------------------------------------------------
    | SISWA
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:siswa')
        ->prefix('siswa')
        ->name('siswa.')
        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | Dashboard
            |--------------------------------------------------------------------------
            */

            Route::get('/dashboard', [SiswaDashboard::class, 'index'])
                ->name('dashboard');


            /*
            |--------------------------------------------------------------------------
            | Buku
            |--------------------------------------------------------------------------
            */

            Route::get('/buku', [SiswaLoan::class, 'index'])
                ->name('buku.index');


            /*
            |--------------------------------------------------------------------------
            | Form Pinjam Buku
            |--------------------------------------------------------------------------
            */

            Route::get('/pinjam/{book}', [SiswaLoan::class, 'create'])
                ->name('loan.create');


            /*
            |--------------------------------------------------------------------------
            | Submit Peminjaman
            |--------------------------------------------------------------------------
            */

            Route::post('/pinjam/{book}', [SiswaLoan::class, 'store'])
                ->name('loan.store');


            /*
            |--------------------------------------------------------------------------
            | Riwayat Peminjaman
            |--------------------------------------------------------------------------
            */

            Route::get('/riwayat', [SiswaLoan::class, 'riwayat'])
                ->name('riwayat');


            /*
            |--------------------------------------------------------------------------
            | Wishlist
            |--------------------------------------------------------------------------
            */

            Route::prefix('wishlist')
                ->name('wishlist.')
                ->group(function () {

                    Route::get('/', [WishlistController::class, 'index'])
                        ->name('index');

                    Route::post('/{book}', [WishlistController::class, 'store'])
                        ->name('store');

                    Route::delete('/{wishlist}', [WishlistController::class, 'destroy'])
                        ->name('destroy');
                });


            /*
            |--------------------------------------------------------------------------
            | Profile
            |--------------------------------------------------------------------------
            */

            Route::get('/profile', [MemberController::class, 'profile'])
                ->name('profile');

            Route::put('/profile/update', [MemberController::class, 'updateProfile'])
                ->name('profile.update');
        });
});