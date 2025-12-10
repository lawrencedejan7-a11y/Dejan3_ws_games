<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GameController;
use App\Models\User;
use App\Models\game;
use App\Models\Score;
use Illuminate\Support\Facades\route;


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
Route::get('/admin/games', [GameController::class, 'index']->namespace('admin.games.index')
);

// Individual game pages
Route::get('/admin/games/{slug}', function ($game) {
    return "<h1>Game Page</h1>";
});

Route::get('/admin/users/{user}', [UserController::class, 'show']);

//need to import user model
Route::get('test',function(){
    return User::find(1)->scores;
});

Route::get('/admin/login', function(){
 return view('admin.auth.login');
});

// block user
Route::put('/admin/users/{user}/block', [UserController::class, 'block']);
// unblock user
Route::put('/admin/users/{user}/unblock', [UserController::class, 'unblock']); 