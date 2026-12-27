<?php

use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\RunProductionMigrationsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('api.contact.store');

Route::post('/run-production-migrations', RunProductionMigrationsController::class)
   ->middleware('throttle:1,10')
    ->name('api.migrations.run');