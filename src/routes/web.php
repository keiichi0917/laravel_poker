<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PokerController;

Route::post('/poker', [PokerController::class, 'store'])->name('poker.store');
Route::get('/image', [PokerController::class, 'show']);
Route::delete('/image/{id}', [PokerController::class, 'destroy']);
Route::get('/images/all', [PokerController::class, 'all']); // ← 全件取得用
Route::get('/images/by-positions', [PokerController::class, 'byPositions']);
Route::get('/images/show', [PokerController::class, 'show']);   // ← これ必須

// routes/web.php
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
