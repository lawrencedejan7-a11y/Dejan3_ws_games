<?php
namespace App\Http\Controllers;

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;


// Admin main page
Route::get('admin', function () {
    return view('admin.index');
});
// route for viewing admin users
Route::get('/admin',[AdminController::class, 'index']);

// Platform user
Route::get('/admin/users/{username}', function ($username) {
    return "<h1>Platform Users</h1>";
});

// All games
Route::get('/admin/games', function () {
    return "<h1>Games</h1>";
});

// Individual game pages
Route::get('/admin/games/{slug}', function ($game) {
    return "<h1>Game Page</h1>";
});

Route::get('/admin/users/{user}', [UserController::class, 'show']);
