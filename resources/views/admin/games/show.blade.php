<x-layout>
    <x-slot:subtitle>
        {{ $game->title }}
    </x-slot>
    <h2>{{ $game->title }}</h2>
    
    <button type="button" class= "btn-danger" id="delete-btn">Delete Game</button>
    <form id="delete-form" action="{{ url('admin/games/' $game->slug) }}" method="POST">>
        @csrf
        @method('DELETE')
    </form>
    <p>{{ $game->description }}</p>
    <p>Author at:
    {{ $game->author->username }}</p>
    <p>Created at: {{ $game->created_at }}</p>
    <h3>Top Scores</h3>
    <div id="top scores">
        @if($game->scores->isEmpty())
            <p>No scores recorded yet.</p>
        @else
            <ol>
                @foreach ($game->scores as $score)
                    <li>{{ $score->user->username }} - {{ $score->points }} points</li>
                @endforeach
            </ol>
        @endif
