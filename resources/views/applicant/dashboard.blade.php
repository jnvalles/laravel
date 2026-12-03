@extends('layout')

@section('title', 'My application')

@section('content')

    <h1 class="mb-4">Hello, {{ auth()->user()->name }}!</h1>

    <p> Your application will be shown here. </p>

@endsection