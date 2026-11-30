@extends('layouts.app')
@section('title',$student->exists ? 'Edit student' : 'Add student')
@section('content')
<a class="back-link" href="{{ route('students.index') }}">← Back to students</a>
<div class="page-heading">
    <div>
        <h1>{{ $student->exists ? 'Edit student' : 'Add student' }}</h1>
        <p class="muted">Create a student profile and login together. All profile fields are required.</p>
    </div>
</div>
<section class="panel form-panel">
    <form method="post" action="{{ $student->exists ? route('students.update',$student) : route('students.store') }}">
        @csrf
        @if($student->exists)
        @method('PUT')
        @endif<div class="form-grid">
        @foreach(['name'=>'Full name','enrollment_code'=>'Enrollment code','email'=>'Login email','class_name'=>'Class'] as $field=>$label)<div>
        <label for="{{ $field }}">{{ $label }} *</label>
        <input id="{{ $field }}" name="{{ $field }}" type="{{ $field==='email' ? 'email' : 'text' }}" maxlength="{{ ['name'=>100,'enrollment_code'=>30,'email'=>150,'class_name'=>60][$field] }}" value="{{ old($field,in_array($field,['name','email']) ? $student->user?->{$field} : $student->{$field}) }}" required
        @if($field==='class_name') list="classes"
        @endif>
    </div>
    @endforeach<datalist id="classes">
    @foreach($classes as $class)<option value="{{ $class }}">
    @endforeach</datalist>
    <div>
        <label for="password">{{ $student->exists ? 'New password (optional)' : 'Password *' }}</label>
        <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" @required(!$student->exists)>
    </div>
    <div>
        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" @required(!$student->exists)>
    </div>
    <div>
        <label for="is_active">Portal access *</label>
        <select id="is_active" name="is_active">
            <option value="1" @selected((string)old('is_active',$student->exists ? (int)$student->user->is_active : 1)==='1')>Enabled</option>
            <option value="0" @selected((string)old('is_active',$student->exists ? (int)$student->user->is_active : 1)==='0')>Disabled</option>
        </select>
    </div>
</div>
<p class="muted small">Choose a class name exactly matching subject records. Enrollment codes use letters, digits, hyphens or underscores and are saved in uppercase. Passwords use 8–72 characters; leave both password fields empty when editing to retain the current password.</p>
<div class="form-actions">
    <button class="button">Save student</button>
    <a class="button secondary" href="{{ route('students.index') }}">Cancel</a>
</div>
</form>
</section>
@endsection
