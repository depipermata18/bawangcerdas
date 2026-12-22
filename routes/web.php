
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\ChatAIController;
use App\Http\Controllers\BPSController;

Route::get('/bps/statistics', [BPSController::class, 'statistics']);
Route::get('/bps/shallot-statistics', [BPSController::class, 'shallotStatistics']);

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

        // API untuk cuaca
Route::get('/api/weather', [WeatherController::class, 'index'])
    ->name('api.weather');

     // API untuk cuaca saat ini di lokasi ini
Route::get('/api/weather/current-location', [
    App\Http\Controllers\WeatherController::class,
    'currentLocation'
])->name('api.weather.current-location');

Route::view('/chat-ai', 'chat-ai')->name('chat-ai');
Route::post('/chat-ai/send', [ChatAIController::class, 'sendMessage'])
    ->name('chat-ai.send');