<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Program;
use App\Notifications\ApplicationStatusUpdated;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ApplicationReviewController extends Controller
{
    /**
     * List of applications with search, filters and pagination.
     */
    public function index(Request $request)
    {
        $applications = Application::with('program')
            ->where('status', '!=', ApplicationStatus::Draft)           // drafts are not yet submitted
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->program_id, fn ($query, $id) => $query->where('program_id', $id))
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('reference_no', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                });
            })
            ->latest('submitted_at')
            ->paginate(10)
            ->withQueryString();

        $programs = Program::orderBy('code')->get();

        return view('admin.applications.index', compact('applications', 'programs'));
    }

    /**
     * The review page of one application.
     */
    public function show(Application $application)
    {
        $application->load(['user', 'program', 'documents', 'reviewer']);

        return view('admin.applications.show', compact('application'));
    }

    /**
     * Change the status and notify the applicant by email.
     */
    public function updateStatus(Request $request, Application $application)
    {
        Gate::authorize('review', $application);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(ApplicationStatus::class)->only(ApplicationStatus::reviewOptions())],
            'remarks' => ['nullable', 'string', 'max:1000', 'required_if:status,rejected'],
        ]);

        $application->markReviewed(
            ApplicationStatus::from($validated['status']),
            $validated['remarks'] ?? null,
            $request->user(),
        );

        // Sends the email. The notification class is created in the Email Notifications lesson
         $application->user->notify(new ApplicationStatusUpdated($application));

        return redirect()->route('admin.applications.show', $application)
            ->with('success', 'Status updated to ' . $application->status->label() . '. The applicant has been notified.');
    }
}