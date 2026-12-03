@extends('layout')

@section('title', 'Sign up')

@section('content')

    <h1 class="mb-2">Create an Applicant Account</h1>
    <p class="mb-4">Already registered? <a href="">Log in</a></p>

    <form action="{{ route('register.store') }}" method="POST" class="form">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}">
            @error('name') <small class="fg-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
            @error('email') <small class="fg-danger">{{ $message }}</small> @enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control">
            @error('password') <small class="fg-danger">{{ $message }}</small> @enderror

        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" >
        </div>

        <div class="mb=4">
            <input type="checkbox" name="terms" id="terms" value="1" class="form-check-input" @checked(old('terms'))> 
            <label for="terms">I agree to the ...</label>

            <br>
            @error('terms') <small class="fg-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-solid theme-primary">Register</button>
        <a href="{{ route('home')}}" class="btn btn-outline theme-secondary">Cancel</a>

    </form>

@endsection
