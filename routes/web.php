<?php

use App\Http\Controllers\NoteController;
use App\Http\Controllers\WorkController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'hub')->name('home');
Route::view('/comedy', 'comedy')->name('comedy');

Route::prefix('dev')->name('dev.')->group(function () {
    Route::view('/', 'dev.home')->name('home');
    Route::get('/work/{slug}', [WorkController::class, 'show'])->name('work.show');
    Route::get('/notes/{slug}', [NoteController::class, 'show'])->name('notes.show');

    Route::view('/proto/catalogue', 'dev.proto-catalogue')->name('proto.catalogue');
});
