<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApplicationRequest;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    public function create(Request $request)
    {
        // only one application per applicant
        if ($request->user()->application()->exists()) {
            return redirect()->route('applicant.dashboard');
        }

        $programs = Program::active()->orderBy('name')->get();

        return view('applicant.application.create', compact('programs'));
    }

    public function store(ApplicationRequest $request)
    {
        abort_if($request->user()->application()->exists(), 403, 
        'You already have an application.');

        $application = $request->user()->application()->create($request->validated() + [
            'reference_no' => 'ADM-' . now()->year . '-' . Str::upper(Str::random(6)),
        ]);

        return redirect()->route('applicant.documents.index', $application)
            ->with('success', 'Application saved. Please upload your requirements.');
    }

    /**
     * Submit the application for review.
     */
    public function submit(Application $application)
    {
        Gate::authorize('update', $application);

        // every required document must be uploaded first
        $uploaded = $application->documents()->pluck('type');
        $missing = collect(ApplicationDocument::TYPES)->except($uploaded->all());

        if ($missing->isNotEmpty()) {
            return back()->with('error', 'Please upload the following before submitting: ' 
            . $missing->implode(', '));
        }

        $application->markSubmitted();

        return redirect()->route('applicant.dashboard')
            ->with('success', 'Your application has been submitted. Reference No.: ' 
            . $application->reference_no);
    }
}
