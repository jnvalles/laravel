@extends('layout')

@section('title', 'My Application')

@section('content')

    <h1 class="mb-4">Hello, {{ auth()->user()->name }}!</h1>

    @if (! $application)

        <div class="card">
            <div class="card-body text-center py-5">
                <h4>You have not started your application yet.</h4>
                <p>Fill out the application form and upload your requirements.</p>
                <a href="{{ route('applicant.application.create') }}" class="btn btn-lg btn-solid theme-primary">Start Application</a>
            </div>
        </div>

    @else

        <table class="table">
            <tr>
                <th>Reference No.</th>
                <td>{{ $application->reference_no }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <x-status-badge :status="$application->status" />
                </td>
            </tr>
            <tr>
                <th>Program</th>
                <td>{{ $application->program->code }} &mdash; {{ $application->program->name }}</td>
            </tr>
            <tr>
                <th>Name</th>
                <td>{{ $application->full_name }}</td>
            </tr>
            <tr>
                <th>Documents uploaded</th>
                <td>{{ $application->documents->count() }} of {{ count(\App\Models\ApplicationDocument::TYPES) }}</td>
            </tr>
            @if ($application->remarks)
                <tr>
                    <th>Remarks</th>
                    <td>{{ $application->remarks }}</td>
                </tr>
            @endif
        </table>

        @can('update', $application)
            <a href="{{ route('applicant.documents.index', $application) }}" class="btn btn-solid theme-primary">Upload Requirements</a>
        @endcan

    @endif

@endsection