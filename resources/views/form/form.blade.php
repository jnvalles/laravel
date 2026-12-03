@extends('layout')

@section('title', 'Sample Form')

@section('content')
    <h1 class="mb-4">Sample Form</h1>

    <form action="{{ route('sample') }}" method="POST">
        @csrf

        <div class="mb-3">
            <input type="text" class="form-control" name="name" placeholder="Enter your name">
        </div>

        <div class="mb-3">
            <input type="text" class="form-control" name="age" placeholder="Enter your age">
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection