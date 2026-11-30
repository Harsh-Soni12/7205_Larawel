<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class SubjectRequest extends FormRequest {
    public function authorize(): bool {
    return true;
}

    protected function prepareForValidation(): void {
    if (is_string($this->input('subject_code'))) {
            $this->merge(['subject_code' => strtoupper(trim($this->input('subject_code')))]);
}
    }

    public function rules(): array {
    return ['subject_code' => ['required',
            'string',
            'regex:/^[A-Z0-9][A-Z0-9_-]*$/',
            'max:30', Rule::unique('subjects')->ignore($this->route('subject'))],
            'subject_name' => ['required',
            'string',
            'max:150'],
            'class_name' => ['required',
            'string',
            'max:60'],
            'teacher_id' => ['required',
            'integer',
            'exists:teachers,id']];
}
}
