<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Item;
use App\Models\Transaction;

use App\Http\Controllers\ItemController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransactionController;

/*
|--------------------------------------------------------------------------
| AUTH & PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('items.index');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    if (Auth::attempt($request->only('email', 'password'))) {
        return redirect()->route('dashboard');
    }
    return back()->with('error', 'Email atau password salah');
});

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

// Katalog barang (publik)
Route::get('/items', [ItemController::class, 'index'])->name('items.index');
Route::get('/items/{id}', [ItemController::class, 'show'])->name('items.show');


/*
|--------------------------------------------------------------------------
| PROTECTED (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

// 📌 DASHBOARD DINAMIS
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->role == 'admin' || $user->role == 'pemilik') {
            // Ganti bagian ini di routes/web.php
            if ($user->role == 'admin') {
                $barangs = Item::with(['category', 'owner'])->latest()->get(); // Pakai 'owner'
            } else {
                $barangs = Item::where('user_id', $user->id)->with(['category', 'owner'])->latest()->get(); // Pakai 'owner'
            }            return view('dashboard', compact('barangs'));
        } else {
            $transactions = Transaction::with('item')->where('user_id', $user->id)->latest()->get();
            return view('dashboard', compact('transactions'));
        }
    })->name('dashboard');

    // CRUD BARANG
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/tambah', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
    Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');
    Route::get('/barang/{id}', [BarangController::class, 'show'])->name('barang.show');

    // TRANSAKSI SEWA & KEMBALIKAN
    Route::get('/rent/process/{item_id}', [TransactionController::class, 'processRent'])->name('transactions.processRent');
    Route::get('/rent/form/{item_id}', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/rent/store/{item_id}', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/my-history', [TransactionController::class, 'history'])->name('transactions.history');
    
    // 📌 RUTE BARU: PENGEMBALIAN BARANG
    Route::post('/return/{id}', [TransactionController::class, 'returnItem'])->name('transactions.return');

});