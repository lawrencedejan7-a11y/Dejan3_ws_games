<x-layout>
    <x-slot:subtitle>
        {{ $user->username }}
</x-slot>
        <div class="section-header">
            <h2>{{ $user->username }}</h2>
              @if(!$user->is_blocked)
            <button class="btn btn-danger" onclick="document.querySelector('dialog').showModal()">Block User</button>
            @else
            <form action={{ url('/admin/users' .$user->username . '/unblock') }}
                method="POST">
                @csrf
                @method('PUT')
            <button>Unblock User</button>
            </form>
            @endif

            {{-- @if ($user->is_blocked)
            <button class="btn btn-danger" onclick="document.querySelector('#unblock').showModal()">Unblock User</button>

            <form action="{{ url('/admin/users/' . $user->username . '/unblock') }}" method="POST">
                @csrf
                @method('PUT')
                <button class="btn btn-success">Unlock User</button>
            </form>
        @else
         <form action={{ url('/admin/users' .$user->username . '/unblock') }}
                method="POST">
                @csrf
                @method('PUT')
            <button>Unblock User</button>
            </form>
            @endif --}}
             <!-- Block User Modal -->
    <dialog>
        <form action="{{ url('admin/users/' . $user->username . '/block') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-body">
                <label>Reason for blocking</label><br>
                <select name="block_reason" required>
                    <option>You have been blocked by an administrator.</option>
                    <option>You have been blocked for spamming.</option>
                    <option>You have been blocked for cheating.</option>
                </select>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn" onclick="document.querySelector('dialog').close()">Cancel</button>
                <button type="submit" class="btn btn-danger">Block</button>
            </div>
        </form>
    </dialog>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        <script>
        (function(){
            const el = document.querySelector('.alert');
            if(!el) return;
            setTimeout(() => {
                el.style.transition = 'opacity 0.5s ease';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 500);
            }, 5000);
        })();
    </script> 
    @endif

            {{-- @if(!$user->is_blocked)
            <button class="btn btn-danger" onclick="document.querySelector('dialog').showModal()">Block User</button>
            @else --}}
            {{-- <form action={{ url('/admin/users' .$user->username . '/unblock') }}
                method="POST">
                @csrf
                @method('PUT')
            <button>Unblock User</button>
            </form>
            @endif --}}
        </div>
       <h2>{{ $user->username }}</h2>
       <p>Email: {{ $user->email }} </p>
       <p>Registration Date:  {{ $user->created_at }}</p>
       <p>Last Login:  {{ $user->last_login ?? 'Never' }}</p>
       {{-- <button>Block</button> --}}
       
       <section>
        <h3> Developed Games</h3>
        @if($user->games->isEmpty())
            <p>This user has not developed any games</p>
        @else
            @foreach ($user->games as $game)
                <div class="game-card">
                    <h4>{{ $game->title }}</h4>
                    <p>{{ $game->description }}</p>
                </div>
            @endforeach
        @endif
    </section>

       <section>
        <h3> Played Games </h3>
        @if($user->playedGames->isEmpty())
            <p>This user has not play any games</p>
        @else
            @foreach ($user->playedGames as $playedGame)
                <div class="playedGame-card">
                    <h4>{{ $playedGame->title }}</h4>
                    <p>{{ $playedGame->description }}</p>
                    <p>Highest Score: {{
                    $playedGame->pivot->scores}}</p>
                </div>             
            @endforeach
        @endif
       </section>
      
</x-layout>