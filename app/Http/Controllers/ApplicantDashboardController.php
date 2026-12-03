<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApplicantDashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $application = $request->user()->application()->with('program', 'documents')->first();

        return view('applicant.dashboard', compact('application'));
    }
}
