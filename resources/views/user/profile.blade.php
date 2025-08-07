@extends('layouts.app')

@section('content')
<div class="container-fluid h-100 d-flex flex-column">
    <h5 class="text-secondary p-3">Profile</h5>
    <div class="row flex-grow-1 w-100 justify-content-center align-items-center text-center">
        <div class="col-md-4">
            @if(!auth()->user()->profileImage)
                <form action="{{ route('profile-images.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="image" required>
                    <button type="submit">Upload Profile Image</button>
                </form>
            @else
                <img src="{{ asset('storage/' . auth()->user()->profileImage->image_path) }}" alt="Profile Image" class="img-fluid">
                <div class="mb-3">
                    <form action="{{ route('profile-images.destroy') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete your profile image?')">Delete Image</button>
                    </form>
                </div>
            @endif
        </div>
        <div class="col-md-4">
            <div class="div">
                <div class="mb-3 text-start">
                    <label for="name">Name:</label>
                    <input type="text" class="form-control" id="name" value="{{ auth()->user()->name }}" readonly>
                </div>
                <div class="mb-3 text-start">
                    <label for="username">Username:</label>
                    <input type="text" class="form-control" id="username" value="{{ auth()->user()->username }}" readonly>
                </div>
                <div class="mb-3 text-start">
                    <label for="email">Email:</label>
                    <input type="email" class="form-control" id="email" value="{{ auth()->user()->email }}" readonly>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection