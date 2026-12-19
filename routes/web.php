<?php

use Filament\Http\Controllers\RedirectToHomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', RedirectToHomeController::class);
Route::redirect('/admin/todays-birthdays', '/admin/todays-reviews');
Route::redirect('/admin/movies', '/admin/game-reviews');
Route::redirect('/admin/birthdays', '/admin/game-reviews');
Route::redirect('/admin/birthday-calendar', '/admin/wishlist');
