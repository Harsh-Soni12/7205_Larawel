<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class TeacherRequest extends FormRequest {
    public function authorize(): bool {
    return true;
}

    protected function prepareForValidation(): void {
    if (is_string($this->input('employee_code'))) {
            $this->merge(['employee_code' => strtoupper(trim($this->input('employee_code')))]);
}
    }

    public function rules(): array {
    return ['name' => ['required',
            'string',
            'max:100'],
            'employee_code' => ['required',
            'string',
            'regex:/^[A-Z0-9][A-Z0-9_-]*$/',
            'max:30', Rule::unique('teachers')->ignore($this->route('teacher'))],
            'email' => ['required',
            'email',
            'max:150'],
            'phone' => ['required',
            'string',
            'max:25',
            'regex:/^\+?(?=(?:\D*\d){7,15}\D*$)[0-9 ()-]{7,25}$/'],
            'department' => ['required',
            'string',
            'max:100']];
}
}
