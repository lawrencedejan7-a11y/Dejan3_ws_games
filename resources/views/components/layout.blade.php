<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WS Games - {{ $subtitle ?? 'Ramos'}}</title>
    {{-- @vite('resources/css/app.css') --}}
    <link rel="stylesheet" href="{{ asset('file css/styles.css') }}">
</head>
<body>
    <header>
        <div class="header-container">
            <h1><a href="{{ url('admin') }}">WS Games</a></h1>
            <nav>
                <ul class="nav-list">
                    <li><a href="{{ url('admin') }}">Admin Users</a></li>
                    <li><a href="{{ url('admin/users') }}">Platform Users</a></li>
                    <li><a href="{{ url('admin/games') }}">Games</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
       {{ $slot }}
    </main>

    <footer>
        <div class="footer-container">
            <p>&copy; Lawrence Dejan| COMTEQ Computer and Business College, 2025</p>
        </div>
    </footer>
</body>
</html>