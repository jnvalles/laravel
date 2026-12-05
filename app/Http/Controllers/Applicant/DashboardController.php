<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        // the logged-in applicant's application (or null if not yet started)
        $application = $request->user()->application()->with(['program', 'documents'])->first();

        return view('applicant.dashboard', compact('application'));
    }
}