<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Program;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        // 1. number of applications per status
        $counts = [];

        foreach (ApplicationStatus::cases() as $status) {
            $counts[$status->value] = Application::where('status', $status)->count();
        }

        // 2. applicants per program
        $programs = Program::withCount([
            'applications',
            'applications as approved_count' => fn ($query) => $query->where('status', ApplicationStatus::Approved),
        ])->orderBy('code')->get();

        // 3. the five newest submissions that are waiting for review
        $latest = Application::with('program')
            ->where('status', ApplicationStatus::Submitted)
            ->latest('submitted_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('counts', 'programs', 'latest'));
    }
}