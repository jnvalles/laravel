@extends('layout')

@section('title', 'Access Denied')

@section('content')

    <div class="text-center py-5">
        <h1 class="fw-bold fg-danger">403</h1>
        <p class="text-lg">{{ $exception->getMessage() ?: 'You are not allowed to access this page.' }}</p>
        <a href="{{ route('home') }}" class="btn btn-solid theme-primary">Back to Home</a>
    </div>

@endsection
