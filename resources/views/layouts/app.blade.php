<!DOCTYPE html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>To-Do</title>

    <!-- styles | script -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-body-tertiary d-flex vh-100 p-3 gap-3">
    <aside class="bg-white shadow-sm rounded border h-100 p-3" style="width: 250px;">
        <div class="container h-100">
            <nav class="navbar">
            </nav>
            <div>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('profile') }}" class="nav-link {{ Request::is('profile') ? 'active' : '' }}">
                            <i class="bi bi-person-circle me-2"></i>Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('tasks') }}" class="nav-link {{ Request::is('tasks') ? 'active' : '' }}">
                            <i class="bi bi-check2-square me-2"></i>Tasks
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('logout') }}" class="nav-link">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </aside>
    <main class="flex-grow-1 bg-white shadow-sm rounded border h-100 p-1">
        @yield('content')
    </main>
</body>
</html>