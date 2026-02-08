<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->prefix('backpanel')->group(function () {
    Route::livewire('users', 'pages::backpanel.users.index')->name('backpanel.users.index');
    Route::livewire('users/create', 'pages::backpanel.users.create')->name('backpanel.users.create');
    Route::livewire('attendances', 'pages::backpanel.attendances.index')->name('backpanel.attendances.index');
    Route::livewire('attendances/create', 'pages::backpanel.attendances.create')->name('backpanel.attendances.create');
});
