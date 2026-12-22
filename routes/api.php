<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BPSController;

Route::get('/bps/statistics', [BPSController::class, 'statistics']);

Route::get('/bps/shallot-statistics', [
    BPSController::class,
    'shallotStatistics'
]);