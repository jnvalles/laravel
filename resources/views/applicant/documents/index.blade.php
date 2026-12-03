@extends('layout')

@section('title', 'Admission Requirements')

@section('content')

    <h1 class="mb-1">Admission Requirements</h1>
    <p class="mb-4">
        Application {{ $application->reference_no }} &mdash;
        {{ $application->program->code }} {{ $application->program->name }}
    </p>

    {{-- 1. Requirements --}}
    <h4 class="mb-1">1. Upload Your Requirements</h4>
    <p>PDF, JPG or PNG, maximum of 2 MB each.</p>

    @error('document')
        <div class="alert theme-danger" role="alert">{{ $message }}</div>
    @enderror

    <table class="table align-middle mb-5">
        <thead>
            <tr>
                <th>Requirement</th>
                <th>Uploaded File</th>
                <th>Upload</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($documentTypes as $type => $label)
                @php $document = $application->documents->firstWhere('type', $type); @endphp
                <tr>
                    <td>
                        <strong>{{ $label }}</strong><br>
                        @if ($document)
                            <span class="badge theme-success">Uploaded</span>
                        @else
                            <span class="badge theme-danger">Missing</span>
                        @endif
                    </td>
                    <td>
                        @if ($document)
                            <a href="{{ route('documents.show', $document) }}" target="_blank">{{ $document->original_name }}</a>
                            <small>({{ $document->sizeForHumans() }})</small>

                            <form action="{{ route('applicant.documents.destroy', $document) }}" method="post" class="d-inline" onsubmit="return confirm('Remove this file?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline theme-danger">Remove</button>
                            </form>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('applicant.documents.store', $application) }}" method="post" enctype="multipart/form-data" class="d-flex gap-2">
                            @csrf
                            <input type="hidden" name="type" value="{{ $type }}">
                            <input type="file" name="document" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png" required>
                            <button type="submit" class="btn btn-sm btn-solid theme-primary">{{ $document ? 'Replace' : 'Upload' }}</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- 2. Submit --}}
    <h4 class="mb-3">2. Submit</h4>

    <form action="{{ route('applicant.application.submit', $application) }}" method="post" onsubmit="return confirm('After submission you can no longer change your requirements. Continue?')">
        @csrf
        <button type="submit" class="btn btn-lg btn-solid theme-success">Submit Application</button>
        <a href="{{ route('applicant.dashboard') }}" class="btn btn-lg btn-outline theme-secondary">Back to Dashboard</a>
    </form>

@endsection