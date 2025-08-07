@extends('layouts.site')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 d-flex align-items-center justify-content-center">
                <figure class="text-center">
                    <img src="https://placehold.co/800x600" alt="placeholder">
                </figure>
            </div>
            <div class="col-md-6 d-flex align-items-center justify-content-center">
                <article class="w-50">
                    <h1>Lorem, ipsum dolor sit amet consectetur adipisicing elit.</h1>
                    <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Et magnam blanditiis dolore voluptatum ipsum, maxime recusandae porro vitae perferendis,
                    fugit reprehenderit quae dolorem laboriosam odio quis velit aspernatur debitis ipsam.
                    </p>
                    <a href="{{ route('login-form') }}" class="btn btn-warning">Get Started</a>
                </article>
            </div>
        </div>
    </div>
@endsection