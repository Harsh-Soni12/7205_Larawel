<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StudentRequest extends FormRequest {
    public function authorize(): bool {
    return true;
}
    protected function prepareForValidation(): void {
    if (is_string($this->input('enrollment_code'))) { $this->merge(['enrollment_code'=>strtoupper(trim($this->input('enrollment_code')))]);
}
    }
    public function rules(): array {
        $student=$this->route('student');
return [
            'name'=>['required',
            'string',
            'max:100'],
            'email'=>['required',
            'string',
            'email',
            'max:150',Rule::unique('users')->ignore($student?->user_id)],
            'enrollment_code'=>['required',
            'string',
            'max:30',
            'regex:/^[A-Z0-9][A-Z0-9_-]*$/',Rule::unique('students')->ignore($student?->id)],
            'class_name'=>['required',
            'string',
            'max:60'],
            'password'=>[$student?'nullable':'required',
            'string',
            'min:8',
            'max:72',
            'confirmed'],
            'is_active'=>['required',
            'boolean'],
        ];
}
}
