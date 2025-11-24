<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(request $request)
    {
    $search = $request->input('search');
    $games = Game::when($search, function ($query, $search) {
        return $query->where('title', 'like', "%{$search}%")
                     ->orWhere('description', 'like', "%{$search}%");
    })
    ->paginate(10)
    ->withQueryString();

    return view()('admin.games.index', compact('games'));
    }
    public function show(Game $game)
    {
    return view('admin.games.show', compact('game'));
    }
    public function destroy(Game $game){
        $game->delete();
        return redirect()->route('admin.games.show')->with('success','Game deleted successfully');
    }
    public function destroy(Game $game){
        $game->delete();
        return redirect()->route('admin.games.index')->with('success','Game successfully deleted ');
    }
    
}
