<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmissionPeriod
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //note: these dates are hardcoded for the purpose of demonstration only.
        //actual values must be saved in settings table in the database and can be change by  admin user.

        $start = now()->setDate(2026, 11, 1)->startOfDay();
        $end = now()->setDate(2027, 3, 31)->endOfDay();

        if (!now()->between($start, $end)) {
            return redirect()->route("home")->with("error", "Admission period is closed. Please try again later.");
        }
        return $next($request);
    }
}
