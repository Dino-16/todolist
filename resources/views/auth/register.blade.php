@extends('layouts.site')

@section('content')
    <div class="container w-25 border shadow-sm rounded p-5 d-flex flex-column">
        <h1 class="text-center">Create Account</h1>
        @if (session('success'))
            <div class="bg-warning-subtle border rounded p-3 mb-3 text-center">
                {{ session('success') }}
            </div>
        @endif
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('name') border-danger @enderror" name="name" id="floatingInput" placeholder="username">
                <label for="floatingInput">Name</label>

                @error('name')
                    <div class="text-danger mt-2 fs-6">
                        {{ $message }}
                    </div>
                @enderror
            </div>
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
                <input type="email" class="form-control @error('email') border-danger @enderror" name="email" id="floatingInput" placeholder="email">
                <label for="floatingInput">Email</label>

                @error('email')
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
            <div class="form-floating mb-3">
                <input type="password" class="form-control" name="password_confirmation" id="floatingPassword" placeholder="Password">
                <label for="floatingPassword">Password Repeat</label>
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-warning w-100">Register</button>
            </div>
            <div class="mb-3 d-flex justify-content-end">
                <a href="{{ route('login') }}" class="nav-link">Login</a>
            </div>
        </form>
    </div>
@endsection