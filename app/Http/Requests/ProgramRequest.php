<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProgramRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;     // the admin route group already protects these pages
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // on update, ignore the program being edited so its own code is not a "duplicate"
            'code' => ['required', 'string', 'max:20', Rule::unique('programs', 'code')->ignore($this->route('program'))],
            'name' => ['required', 'string', 'max:255'],
            'college' => ['required', 'string', 'max:255'],
            'slots' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}