@extends('layout')

@section('title', $application->reference_no)

@section('content')

    <a href="{{ route('admin.applications.index') }}">&larr; Back to list</a>

    <h1 class="mt-2 mb-4">
        {{ $application->full_name }}
        <x-status-badge :status="$application->status" />
    </h1>

    {{-- 1. Applicant information --}}
    <h4 class="mb-3">Applicant Information</h4>

    <table class="table mb-5">
        <tr>
            <th>Reference No.</th>
            <td>{{ $application->reference_no }}</td>
        </tr>
        <tr>
            <th>Program</th>
            <td>{{ $application->program->code }} &mdash; {{ $application->program->name }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $application->user->email }}</td>
        </tr>
        <tr>
            <th>Birth Date</th>
            <td>{{ $application->birth_date->format('F d, Y') }} ({{ $application->birth_date->age }} yrs old)</td>
        </tr>
        <tr>
            <th>Sex</th>
            <td>{{ ucfirst($application->sex) }}</td>
        </tr>
        <tr>
            <th>Mobile Number</th>
            <td>{{ $application->contact_number }}</td>
        </tr>
        <tr>
            <th>Address</th>
            <td>{{ $application->address }}</td>
        </tr>
        <tr>
            <th>Last School Attended</th>
            <td>{{ $application->last_school_attended }}</td>
        </tr>
        <tr>
            <th>General Average</th>
            <td>{{ $application->general_average }}</td>
        </tr>
        <tr>
            <th>Submitted</th>
            <td>{{ $application->submitted_at?->format('M d, Y h:i A') }}</td>
        </tr>
        @if ($application->reviewer)
            <tr>
                <th>Reviewed By</th>
                <td>{{ $application->reviewer->name }} on {{ $application->reviewed_at->format('M d, Y h:i A') }}</td>
            </tr>
        @endif
    </table>

    {{-- 2. Uploaded requirements --}}
    <h4 class="mb-3">Uploaded Requirements</h4>

    <table class="table align-middle mb-5">
        @forelse ($application->documents as $document)
            <tr>
                <td>{{ $document->label() }}</td>
                <td>{{ $document->original_name }} <small>({{ $document->sizeForHumans() }})</small></td>
                <td>
                    <a href="{{ route('documents.show', $document) }}" target="_blank" class="btn btn-sm btn-outline theme-secondary">Open</a>
                </td>
            </tr>
        @empty
            <tr>
                <td class="text-center py-4">No documents uploaded.</td>
            </tr>
        @endforelse
    </table>

    {{-- 3. Update the status --}}
    <h4 class="mb-3">Update Status</h4>

    <form action="{{ route('admin.applications.status', $application) }}" method="post">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            @foreach (\App\Enums\ApplicationStatus::reviewOptions() as $option)
                <input type="radio" name="status" id="status_{{ $option->value }}" value="{{ $option->value }}" @checked(old('status', $application->status->value) === $option->value)>
                <label for="status_{{ $option->value }}" class="me-3">{{ $option->label() }}</label>
            @endforeach
            <br>
            @error('status') <small class="fg-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-4">
            <label for="remarks" class="form-label">Remarks</label>
            <textarea name="remarks" id="remarks" rows="4" class="form-control" placeholder="Required when rejecting">{{ old('remarks', $application->remarks) }}</textarea>
            @error('remarks') <small class="fg-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-solid theme-primary">Save and Notify Applicant</button>
    </form>

@endsection