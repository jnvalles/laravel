<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Notifications\WelcomeApplicant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = User::create($request->safe()->only(['name', 'email', 'password']));

        $user->notify(new WelcomeApplicant());

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('applicant.dashboard')
            ->with('success', 'Welcome, ' . $user->name . '! Your applicant account has been created.');
    }
}
