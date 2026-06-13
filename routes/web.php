<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TelegramWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
    $teams = \App\Models\Team::all();
    $i = 0;
    foreach ($teams as $team) {
        if ($team->games->count() == 3) {
            $i++;
        }
    }
    dd($i);

    return $game->game_timestamp;
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::post('/telegram/webhook', [TelegramWebhookController::class, 'handle']);

Route::get('/telegram-test', function () {

    $token = env('TELEGRAM_BOT_TOKEN');

    return Http::post(
        "https://api.telegram.org/bot{$token}/sendMessage",
        [
            'chat_id' => 110032134,
            'text' => 'Laravel test'
        ]
    )->json();
});
