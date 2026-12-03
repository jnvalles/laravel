<?php

namespace App\Http\Controllers;
use App\Models\Program;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $name = 'Juan Dela Cruz';
        $age = 30;

        $programs = Program::all();

        return view('welcome', compact('name', 'age', 'programs'));
    }

    public function apply()
    {
        return view('apply');
    }

   public function sampleform()
{
    return view('form.form');
}

    public function request(Request $request)
    {
        return redirect()->route('home')->with('success', 'Form submitted successfully!');
    }
}