@extends('layout')

@section('title', 'Page Not Found')

@section('content')

    <div class="text-center py-5">
        <h1 class="fw-bold fg-danger">404</h1>
        <p class="text-lg">Sorry, the page you are looking for could not be found.</p>
        <a href="{{ route('home') }}" class="btn btn-solid theme-primary">Back to Home</a>
    </div>

@endsection
