@extends('layout')

@section('title', 'Login')

@section('content')

    <h1 class="mb-4">Login</h1>

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" autofocus>
            @error('email') <small class="fg-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control">
            @error('password') <small class="fg-danger">{{ $message }}</small> @enderror
        </div>
        <div class="mb-4">
            <input type="checkbox" name="remember" id="remember" value="1" class="form-check-input">
            <label for="remember">Remember me</label>
        </div>
        <button type="submit" class="btn btn-solid theme-primary">Login</button>
    </form>
    <p class="mt-4">Not account yet? <a href="{{ route('register') }}">Sign up</a></p>

@endsection