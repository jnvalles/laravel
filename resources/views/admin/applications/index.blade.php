@extends('layout')

@section('title', 'Applications')

@section('content')

    <h1 class="mb-4">Applications</h1>

    {{-- Search and filters (GET form: the values appear in the URL) --}}
    <form action="{{ route('admin.applications.index') }}" method="get" class="grid gap-3 mb-4">
        <div class="g-col-12 md:g-col-4">
            <input type="text" name="search" class="form-control" placeholder="Search name or reference no." value="{{ request('search') }}">
        </div>

        <div class="g-col-12 md:g-col-3">
            <select name="status" class="form-control">
                <option value="">All statuses</option>
                @foreach (\App\Enums\ApplicationStatus::cases() as $status)
                    @continue($status === \App\Enums\ApplicationStatus::Draft)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </div>

        <div class="g-col-12 md:g-col-3">
            <select name="program_id" class="form-control">
                <option value="">All programs</option>
                @foreach ($programs as $program)
                    <option value="{{ $program->id }}" @selected(request('program_id') == $program->id)>{{ $program->code }}</option>
                @endforeach
            </select>
        </div>

        <div class="g-col-12 md:g-col-2">
            <button type="submit" class="btn btn-solid theme-primary">Filter</button>
            <a href="{{ route('admin.applications.index') }}" class="btn btn-outline theme-secondary">Reset</a>
        </div>
    </form>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Reference No.</th>
                <th>Applicant</th>
                <th>Program</th>
                <th>Average</th>
                <th>Submitted</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($applications as $application)
                <tr>
                    <td>{{ $application->reference_no }}</td>
                    <td>{{ $application->last_name }}, {{ $application->first_name }}</td>
                    <td>{{ $application->program->code }}</td>
                    <td>{{ $application->general_average }}</td>
                    <td>{{ $application->submitted_at?->format('M d, Y') }}</td>
                    <td><x-status-badge :status="$application->status" /></td>
                    <td>
                        <a href="{{ route('admin.applications.show', $application) }}" class="btn btn-sm btn-outline theme-primary">Review</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4">No applications found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $applications->links() }}
    </div>

@endsection