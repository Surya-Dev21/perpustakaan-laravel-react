<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'katalog' : 'login');
});

Route::livewire('/login', 'pages::auth.login')
    ->middleware('guest')
    ->name('login');

Route::livewire('/register', 'pages::auth.register')
    ->middleware('guest')
    ->name('register');

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::livewire('/katalog', 'pages::user.catalog')->name('katalog');
    Route::livewire('/buku/{buku}', 'pages::user.book-detail')->name('buku.detail');
    Route::livewire('/dipinjam', 'pages::user.borrowed')->name('dipinjam');
    Route::livewire('/riwayat', 'pages::user.history')->name('riwayat');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::livewire('/dashboard', 'pages::admin.dashboard')->name('dashboard');
    Route::livewire('/buku', 'pages::admin.books')->name('books');
    Route::livewire('/buku/tambah', 'pages::admin.book-form')->name('books.create');
    Route::livewire('/buku/{buku}/edit', 'pages::admin.book-form')->name('books.edit');
    Route::livewire('/kategori', 'pages::admin.categories')->name('categories');
    Route::livewire('/pengguna', 'pages::admin.users')->name('users');
    Route::livewire('/peminjaman', 'pages::admin.loans')->name('loans');
    Route::livewire('/pengembalian', 'pages::admin.returns')->name('returns');
    Route::livewire('/riwayat', 'pages::admin.history')->name('history');
    Route::livewire('/settings', 'pages::admin.settings')->name('settings');
});
