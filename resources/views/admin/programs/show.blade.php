@extends('layout')
@section('title', $program->code)

@section('content')

    <h2 class="mb-4">
        {{ $program->code }} &mdash; {{ $program->name }}
    </h2>

    <table class="table">
        <tr>
            <th>Code</th>
            <td>{{ $program->code }}</td>
        </tr>
        <tr>
            <th>Program Name</th>
            <td>{{ $program->name }}</td>
        </tr>
        <tr>
            <th>College</th>
            <td>{{ $program->college }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                @if($program->is_active)
                    <span class="badge theme-success">Active</span>
                @else
                    <span class="badge theme-secondary">Inactive</span>
                @endif
            </td>
        </tr>
        <tr>
            <th>Date Created</th>
            <td>{{ $program->created_at }}</td>
        </tr>
    </table>

    <a href="{{ route('admin.programs.edit', $program) }}" class="btn btn-sm btn-outline theme-primary">Edit</a>
    <a href="{{ route('admin.programs.index') }}" class="btn btn-sm btn-secondary">Return to List</a>
 <button type="submit" class="btn btn-solid theme-primary">Save and Notify Applicant</button>
    </form>

@endsection