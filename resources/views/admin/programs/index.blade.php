@extends('layout')

@section('title', 'Program List')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Programs</h1>
        <a href="{{ route('admin.programs.create') }}" class="btn btn-solid theme-primary">Add Program</a>
    </div>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Code</th>
                <th>Program Name</th>
                <th>College</th>
                <th>Slots</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($programs as $program)
                <tr>
                    <td>{{ $program->code }}</td>
                    <td>{{ $program->name }}</td>
                    <td>{{ $program->college }}</td>
                    <td>{{ $program->slots }}</td>
                    <td>
                        @if ($program->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.programs.show', $program) }}"
                           class="btn btn-sm btn-outline theme-secondary">View</a>
                        <a href="{{ route('admin.programs.edit', $program) }}"
                           class="btn btn-sm btn-outline theme-primary">Edit</a>
                        <form action="{{ route('admin.programs.destroy', $program) }}" method="post"
                              class="d-inline"
                              onsubmit="return confirm('Delete {{ $program->code }}?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline theme-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4">No programs yet</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $programs->links() }}
    </div>
@endsection