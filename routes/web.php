<?php

use App\Http\Controllers\IclockController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');
Route::get('/iclock/cdata', [IclockController::class, 'handshake']);
Route::post('/iclock/cdata', [IclockController::class, 'receiveRecords']);
Route::get('/iclock/getrequest', [IclockController::class, 'getrequest']);
Route::post('/iclock/devicecmd', [IclockController::class, 'devicecmd']);
Route::get('/iclock/test', [IclockController::class, 'test']);

Route::livewire('dashboard', 'pages::dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/settings.php';
require __DIR__.'/backpanel.php';
