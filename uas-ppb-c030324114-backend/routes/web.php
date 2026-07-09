<?php

use App\Http\Controllers\GudangController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::post('/tes-post', function () {
    return 'POST BERHASIL';
});

Route::post('/tes-post-auth', function (Request $request) {
    dd(
        auth()->check(),
        auth()->id(),
        session()->getId()
    );
})->middleware('auth');

Route::get('/', fn () => redirect('/login'));

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ✅ SEMUA ROUTE GUDANG PAKAI AUTH
Route::middleware('auth')->group(function () {
    Route::resource('gudang', GudangController::class);
});

Route::get('/debug-session', function () {
    return response()->json([
        'is_logged_in' => auth()->check(),
        'session_driver' => config('session.driver'),
        'db_connection_ok' => (function () {
            try {
                \DB::connection()->getPdo();
                return true;
            } catch (\Exception $e) {
                return $e->getMessage();
            }
        })(),
    ]);
});

Route::get('/check-session', function () {
    return response()->json([
        'is_logged_in' => auth()->check(),
        'user' => auth()->user() ? auth()->user()->email : null,
        'user_id' => auth()->id(),
        'session_id' => session()->getId(),
        'session_data' => session()->all(),
        'cookies' => request()->cookies->all(),
        'headers' => [
            'user_agent' => request()->userAgent(),
        ],
    ]);
})->middleware('auth');