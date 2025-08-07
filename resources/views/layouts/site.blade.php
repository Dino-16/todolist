<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>To-Do</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex bg-body tertiary flex-column min-vh-100">
    <header class="bg-white p-3">
        <nav class="navbar shadow-sm border rounded p-3">
            <a href="#" class="navbar-brand">To-Do</a>
            <div class="justify-content-end">
                <ul class="navbar-nav d-flex flex-row gap-3">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link {{ Request::is('/') ? 'active' : '' }} p-1">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('about') }}" class="nav-link {{ Request::is('about') ? 'active' : ''}} p-1">About</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('contact') }}" class="nav-link {{ Request::is('contact') ? 'active' : ''}} p-1">Contact</a>
                    </li>
                    <li>
                        <a href="{{ route('register-form') }}" class="btn btn-warning p-1 text-white">Register</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    <main class="flex-grow-1 d-flex align-items-center justify-content-center p-3">
        @yield('content')
    </main>
</body>
</html>