<?php

use App\Http\Controllers\ParticipantController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ParticipantController::class, 'index'])->name('home');
Route::post('/api/participants', [ParticipantController::class, 'store'])->name('participants.store');
Route::delete('/api/participants', [ParticipantController::class, 'destroyAll'])->name('participants.clear');