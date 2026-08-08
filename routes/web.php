<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\ProfileController;
use App\Models\Game;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'recentGames' => Game::with('user')->latest('id')->take(6)->get(),
        'stats' => [
            'games' => Game::count(),
            'players' => Game::query()
                ->selectRaw('black_player as p')->union(Game::query()->selectRaw('white_player as p'))
                ->get()->pluck('p')->unique()->count(),
            'members' => User::count(),
        ],
    ]);
})->name('home');

// เปิดให้ทุกคนดูรายการเกมได้
Route::get('/games', [GameController::class, 'index'])->name('games.index');

// แนะนำโปรแกรมรีวิวเกม KataSensei (หน้าสาธารณะ)
Route::view('/katasensei', 'katasensei')->name('katasensei');

// โปรไฟล์นักเล่น (สาธารณะ) — {name} รับชื่อผู้เล่นแบบ url-encoded
Route::get('/players', [PlayerController::class, 'index'])->name('players.index');
Route::get('/players/search', [PlayerController::class, 'search'])->name('players.search');

// แก้ไขข้อมูลนักเล่น (ต้องเข้าสู่ระบบ)
Route::middleware('auth')->group(function () {
    Route::get('/players/{name}/edit', [PlayerController::class, 'editProfile'])->name('players.edit')->where('name', '[^/]+');
    Route::put('/players/{name}', [PlayerController::class, 'updateProfile'])->name('players.update')->where('name', '[^/]+');
});

Route::get('/players/{name}', [PlayerController::class, 'show'])->name('players.show')->where('name', '[^/]+');

// ต้องเข้าสู่ระบบก่อนจึงจะลง/แก้ไขเกมได้
Route::middleware('auth')->group(function () {
    Route::get('/games/create', [GameController::class, 'create'])->name('games.create');
    Route::post('/games', [GameController::class, 'store'])->name('games.store');
    Route::get('/games/{game}/edit', [GameController::class, 'edit'])->name('games.edit');
    Route::put('/games/{game}', [GameController::class, 'update'])->name('games.update');
    Route::delete('/games/{game}', [GameController::class, 'destroy'])->name('games.destroy');

    Route::get('/dashboard', function () {
        return view('dashboard', [
            'games' => request()->user()->games()->latest('id')->paginate(10),
        ]);
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ต้องอยู่ท้ายสุด เพราะจับ slug แบบไดนามิก
Route::get('/games/{game}', [GameController::class, 'show'])->name('games.show');

require __DIR__.'/auth.php';
