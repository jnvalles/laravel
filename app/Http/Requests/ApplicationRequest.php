<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->isApplicant();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'program_id' => ['required', Rule::exists('programs', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date', 'before:-15 years'],
            'sex' => ['required', Rule::in(['male', 'female'])],
            'contact_number' => ['required', 'regex:/^09\d{9}$/'],
            'address' => ['required', 'string', 'max:500'],
            'last_school_attended' => ['required', 'string', 'max:255'],
            'general_average' => ['required', 'numeric', 'between:75,100'],
        ];
    }
    public function messages(): array
    {
        return [
            'contact_number.regex' => 'The contact number must be an 11-digit mobile number starting with 09.',
            'birth_date.before' => 'Applicants must be at least 15 years old.',
        ];
    }

    public function attributes(): array
    {
        return [
            'program_id' => 'program',
            'general_average' => 'general weighted average',
        ];
    }
}
