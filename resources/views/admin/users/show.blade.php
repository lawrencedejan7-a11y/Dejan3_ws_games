<x-layout>
    <x-slot:subtitle>
        {{ $user->usrname }}
    </x-slot>
    <h2>{{ $user->username }}</h2>
    <p>Registered on: {{ $user->created_at }}</p>
    <p>Last Login: {{ $user->last_login ?? 'Never' }}</p>
    <button>Block</button>

    <section>
        <header>Developed Games</header>
        @if($user->games->isEmpty())
            <p>This user has not developed any games yet..</p>
        @else
            @foreach ($user->games as $game)
                <div class="game-card">
                    <h3>{{ $game->title }}</h3>
                    <p>{{ $game->description }}</p>
                    <p>Highest Score: {{ 
                    $game->pivot->score }}
                </div>
            @endforeach
        @endif
    </section>
    <section>
        <header>played Games</header>
        @if($user->scores->isEmpty())
            <p>This user has not played any games yet..</p>
        @else
            @foreach ($user->scores as $score)
                <div class="Played game-card">
                    <h3>{{ $score->game->title }}</h3>
                    <p>Score: {{ $score->points }}</p>
                </div>
            @endforeach
        @endif
</x-layout>   