<?php

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\LoanController;
use App\Http\Controllers\Admin\ReturnController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\BorrowedController;
use App\Http\Controllers\User\CatalogController;
use App\Http\Controllers\User\BookDetailController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\HistoryController as UserHistoryController;
use App\Http\Controllers\User\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return redirect()->route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'beranda');
});

// Login tetap bisa diakses saat sudah login agar pengguna bisa berganti akun/role.
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store']);

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::middleware(['auth', 'no-admin'])->group(function () {
    Route::get('/beranda', [UserDashboardController::class, 'index'])->name('beranda');
    Route::get('/katalog', [CatalogController::class, 'index'])->name('katalog');
    Route::get('/buku/{buku}', [BookDetailController::class, 'show'])->name('buku.detail');
    Route::post('/buku/{buku}/pinjam', [BookDetailController::class, 'borrow'])->name('buku.borrow');
    Route::get('/dipinjam', [BorrowedController::class, 'index'])->name('dipinjam');
    Route::get('/riwayat', [UserHistoryController::class, 'index'])->name('riwayat');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfileController::class, 'updateProfile'])->name('profil.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');

    Route::post('/notifications/read', function (Request $request) {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back();
    })->name('notifications.read');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/activities', [DashboardController::class, 'activities'])->name('dashboard.activities');

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{kategori}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{kategori}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{kategori}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/books', [BookController::class, 'index'])->name('books');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{buku}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{buku}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{buku}', [BookController::class, 'destroy'])->name('books.destroy');
    Route::put('/books/{buku}/stok', [BookController::class, 'updateStock'])->name('books.update-stock');

    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/loans', [LoanController::class, 'index'])->name('loans');
    Route::put('/loans/{peminjaman}/return', [LoanController::class, 'return'])->name('loans.return');
    Route::put('/loans/{peminjaman}/extend', [LoanController::class, 'extend'])->name('loans.extend');

    Route::get('/returns', [ReturnController::class, 'index'])->name('returns');
    Route::put('/returns/{peminjaman}/process', [ReturnController::class, 'process'])->name('returns.process');

    Route::get('/history', [HistoryController::class, 'index'])->name('history');
    Route::get('/history/print', [HistoryController::class, 'preview'])->name('history.print');

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::post('/notifications/read', function (Request $request) {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back();
    })->name('notifications.read');
});
