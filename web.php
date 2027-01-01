<?php

use App\Http\Controllers\GolfController;
use Illuminate\Support\Facades\Route;

Route::prefix('golf')->name('golf.')->group(function () {
    Route::get('/', [GolfController::class, 'index'])->name('index');
    Route::get('/sum', [GolfController::class, 'sum'])->name('sum');
    Route::get('/{hole}', [GolfController::class, 'show'])->name('show');
    Route::post('/{hole}/mark', [GolfController::class, 'mark'])->name('mark');
});
