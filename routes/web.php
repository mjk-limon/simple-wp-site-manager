<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\WpSiteController;

// Route::middleware(['auth'])->group(function () {
Route::redirect('/', '/sites');
Route::resource('sites', WpSiteController::class)->except(['show', 'edit', 'update']);
Route::post('sites/{site}/control', [WpSiteController::class, 'control'])->name('sites.control');
// });
