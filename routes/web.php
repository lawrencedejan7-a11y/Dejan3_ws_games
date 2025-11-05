<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

// Default welcome page
Route::get('/', function () {
    return view('welcome');
});
// Admin dashboard
Route::get('/admin',[admincontroller::class,'index']);  

// Admin dashboard 
Route::get('/admin', function () {
    return view('admin.games.index');
});

// Platform user
Route::get('/admin/user/{username}', function ($username) {
    return "<h1>User: $username</h1>";
});

// All games
Route::get('/admin/games', function () {
    return view('admin.games.index');
});

// Individual game page
Route::get('/admin/games/{slug}', function ($slug) {
    return view('admin.games.index');
});

// Block user
Route::put('/admin/users/{username}/block', function ($username) {
    return "<h1>Blocking user: $username...</h1>";
});

// Unblock user
Route::put('/admin/users/{username}/unblock', function ($username) {
    return "<h1>Unblocking user: $username...</h1>";
});

// Delete game
Route::delete('/admin/games/{slug}', function ($slug) {
    return "<h1>Deleting game: $slug...</h1>";
});
