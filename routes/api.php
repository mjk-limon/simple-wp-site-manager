<?php

use App\Http\Controllers\Api\MonitorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/monitor-status', [MonitorController::class, 'receiveStatus']);
