<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanelController;

Route::get('/', [PanelController::class,'home'])->name('home');
Route::get('/photos', [PanelController::class,'photos'])->name('photos');
Route::get('/contact', [PanelController::class,'contact'])->name('contact');
