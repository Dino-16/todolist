@extends('layouts.site')

@section('content')
    <div class="container w-25 border shadow-sm rounded p-5 d-flex flex-column">
        <h1 class="text-center">Get Started</h1>
        @if(session('status'))
            <div class="bg-warning-subtle border rounded p-3 mb-3 text-center">
                {{ session('status') }}
            </div>
        @endif
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('username') border-danger @enderror" name="username" id="floatingInput" placeholder="username">
                <label for="floatingInput">Username</label>

            @error('username')
                <div class="text-danger mt-2 fs-6">
                    {{ $message }}
                </div>
            @enderror
            </div>
            <div class="form-floating mb-3">
                <input type="password" class="form-control @error('password') border-danger @enderror" name="password" id="floatingPassword" placeholder="Password">
                <label for="floatingPassword">Password</label>

            @error('password')
                <div class="text-danger mt-2 fs-6">
                    {{ $message }}
                </div>
            @enderror
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-warning w-100">Login</button>
            </div>
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <div>
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Remember</label>
                </div>
                <a href="{{ route('register') }}" class="nav-link">Register</a>
            </div>
        </form>
    </div>
@endsection