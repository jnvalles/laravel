<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\ProgramRequest;
use App\Http\Controllers\Controller;
use App\Models\Program;

use Illuminate\Support\Facades\Gate;


class ProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('manage-programs');

        $programs = Program::paginate(10);

        return view('admin.programs.index', compact('programs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('manage-programs');

        return view('admin.programs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProgramRequest $request)
    {
        Gate::authorize('manage-programs');

        Program::create($request->validated());

        return redirect()->route('admin.programs.index')->with('success', 'Program Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Program $program)
    {
        Gate::authorize('manage-programs');

        return view('admin.programs.show', compact('program'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Program $program)
    {
        Gate::authorize('manage-programs');

        return view('admin.programs.edit', compact('program'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProgramRequest $request, Program $program)
    {
        Gate::authorize('manage-programs');

        $program->update($request->validated());

        return redirect()
            ->route('admin.programs.index')
            ->with('success', "Program {$program->code} updated successfully");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Program $program)
    {
        Gate::authorize('manage-programs');

        $code = $program->code;
        $program->delete();

        return redirect()->route('admin.programs.index')
            ->with('success', "Program {$code} deleted successfully.");
    }
}
