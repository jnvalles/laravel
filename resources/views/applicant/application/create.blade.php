@extends('layout')

@section('title', 'Application Form')

@section('content')

    <h1 class="mb-4">Application Form</h1>

    <form action="{{ route('applicant.application.store') }}" method="post">
        @csrf

        <div class="mb-3">
            <label for="program_id" class="form-label">Program Applied For</label>
            <select name="program_id" id="program_id" class="form-control">
                <option value="">-- Select a program --</option>
                @foreach ($programs as $program)
                    <option value="{{ $program->id }}" @selected(old('program_id') == $program->id)>
                        {{ $program->code }} - {{ $program->name }}
                    </option>
                @endforeach
            </select>
            @error('program_id') <small class="fg-danger">{{ $message }}</small> @enderror
        </div>

        <div class="grid gap-3 mb-3">
            <div class="g-col-12 md:g-col-4">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name') }}">
                @error('first_name') <small class="fg-danger">{{ $message }}</small> @enderror
            </div>

            <div class="g-col-12 md:g-col-4">
                <label for="middle_name" class="form-label">Middle Name</label>
                <input type="text" name="middle_name" id="middle_name" class="form-control" value="{{ old('middle_name') }}">
                @error('middle_name') <small class="fg-danger">{{ $message }}</small> @enderror
            </div>

            <div class="g-col-12 md:g-col-4">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" name="last_name" id="last_name" class="form-control" value="{{ old('last_name') }}">
                @error('last_name') <small class="fg-danger">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="grid gap-3 mb-3">
            <div class="g-col-12 md:g-col-4">
                <label for="birth_date" class="form-label">Birth Date</label>
                <input type="date" name="birth_date" id="birth_date" class="form-control" value="{{ old('birth_date') }}">
                @error('birth_date') <small class="fg-danger">{{ $message }}</small> @enderror
            </div>

            <div class="g-col-12 md:g-col-4">
                <label class="form-label d-block">Sex</label>
                <input type="radio" name="sex" id="sex_male" value="male" @checked(old('sex') === 'male')>
                <label for="sex_male" class="me-3">Male</label>
                <input type="radio" name="sex" id="sex_female" value="female" @checked(old('sex') === 'female')>
                <label for="sex_female">Female</label>
                <br>
                @error('sex') <small class="fg-danger">{{ $message }}</small> @enderror
            </div>

            <div class="g-col-12 md:g-col-4">
                <label for="contact_number" class="form-label">Mobile Number</label>
                <input type="text" name="contact_number" id="contact_number" class="form-control" placeholder="09XXXXXXXXX" value="{{ old('contact_number') }}">
                @error('contact_number') <small class="fg-danger">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Complete Address</label>
            <textarea name="address" id="address" rows="2" class="form-control">{{ old('address') }}</textarea>
            @error('address') <small class="fg-danger">{{ $message }}</small> @enderror
        </div>

        <div class="grid gap-3 mb-4">
            <div class="g-col-12 md:g-col-8">
                <label for="last_school_attended" class="form-label">Last School Attended</label>
                <input type="text" name="last_school_attended" id="last_school_attended" class="form-control" value="{{ old('last_school_attended') }}">
                @error('last_school_attended') <small class="fg-danger">{{ $message }}</small> @enderror
            </div>

            <div class="g-col-12 md:g-col-4">
                <label for="general_average" class="form-label">General Weighted Average</label>
                <input type="number" step="0.01" name="general_average" id="general_average" class="form-control" value="{{ old('general_average') }}">
                @error('general_average') <small class="fg-danger">{{ $message }}</small> @enderror
            </div>
        </div>

        <p>Please check your details before saving. After saving, they can no longer be changed.</p>

        <button type="submit" class="btn btn-solid theme-primary">Save and Continue</button>
        <a href="{{ route('applicant.dashboard') }}" class="btn btn-outline theme-secondary">Cancel</a>
    </form>

@endsection