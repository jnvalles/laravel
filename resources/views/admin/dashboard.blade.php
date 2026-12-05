@extends('layout')

@section('title', 'Admin Dashboard')

@section('content')

    <h1 class="mb-4">Admin Dashboard</h1>

    {{-- 1. One card per status --}}
    <div class="grid gap-3 mb-5">
        @foreach (\App\Enums\ApplicationStatus::cases() as $status)
            <div class="g-col-6 md:g-col-2">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h2 class="mb-2">{{ $counts[$status->value] }}</h2>
                        <a href="{{ route('admin.applications.index', ['status' => $status->value]) }}">
                            <x-status-badge :status="$status" />
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- 2. Newly submitted applications --}}
    <h4 class="mb-3">Newly Submitted</h4>

    <table class="table table-striped align-middle mb-5">
        <thead>
            <tr>
                <th>Reference No.</th>
                <th>Applicant</th>
                <th>Program</th>
                <th>Submitted</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($latest as $application)
                <tr>
                    <td>{{ $application->reference_no }}</td>
                    <td>{{ $application->full_name }}</td>
                    <td>{{ $application->program->code }}</td>
                    <td>{{ $application->submitted_at->diffForHumans() }}</td>
                    <td>
                        <a href="{{ route('admin.applications.show', $application) }}" class="btn btn-sm btn-outline theme-primary">Review</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4">No new submissions.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- 3. Applicants per program --}}
    <h4 class="mb-3">Applicants per Program</h4>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Program</th>
                <th>Slots</th>
                <th>Applicants</th>
                <th>Approved</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($programs as $program)
                <tr>
                    <td>{{ $program->code }} &mdash; {{ $program->name }}</td>
                    <td>{{ $program->slots }}</td>
                    <td>{{ $program->applications_count }}</td>
                    <td>{{ $program->approved_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

@endsection