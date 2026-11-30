@extends('layouts.app')
@section('title', $teacher->exists ? 'Edit teacher' : 'Add teacher')
@section('content')
<a class="back-link" href="{{ route('teachers.index') }}">← Back to teachers</a>
<div class="page-heading">
    <div>
        <span class="eyebrow">FACULTY RECORD</span>
        <h1>{{ $teacher->exists ? 'Edit teacher' : 'Add teacher' }}</h1>
        <p class="muted">All fields are required. Codes must be unique.</p>
    </div>
</div>
<section class="panel form-panel">
    <form method="post" action="{{ $teacher->exists ? route('teachers.update',$teacher) : route('teachers.store') }}">
        @csrf
        @if($teacher->exists)
        @method('PUT')
        @endif<div class="form-grid">
        <div>
            <label for="name">Full name <span class="required">*</span>
            </label>
            <input id="name" name="name" type="text" maxlength="100" value="{{ old('name',$teacher->name) }}" required
            @error('name') aria-invalid="true" aria-describedby="name-error"
            @enderror>
            @error('name')<span class="field-error" id="name-error">{{ $message }}</span>
            @enderror</div>
            <div>
                <label for="employee_code">Employee code <span class="required">*</span>
                </label>
                <input id="employee_code" name="employee_code" type="text" maxlength="30" value="{{ old('employee_code',$teacher->employee_code) }}" required
                @error('employee_code') aria-invalid="true" aria-describedby="employee_code-error"
                @enderror>
                @error('employee_code')<span class="field-error" id="employee_code-error">{{ $message }}</span>
                @enderror</div>
                <div>
                    <label for="email">Email address <span class="required">*</span>
                    </label>
                    <input id="email" name="email" type="email" maxlength="150" value="{{ old('email',$teacher->email) }}" required
                    @error('email') aria-invalid="true" aria-describedby="email-error"
                    @enderror>
                    @error('email')<span class="field-error" id="email-error">{{ $message }}</span>
                    @enderror</div>
                    <div>
                        <label for="phone">Phone number <span class="required">*</span>
                        </label>
                        <input id="phone" name="phone" type="tel" maxlength="25" value="{{ old('phone',$teacher->phone) }}" required
                        @error('phone') aria-invalid="true" aria-describedby="phone-error"
                        @enderror>
                        @error('phone')<span class="field-error" id="phone-error">{{ $message }}</span>
                        @enderror</div>
                        <div>
                            <label for="department">Department <span class="required">*</span>
                            </label>
                            <input id="department" name="department" type="text" maxlength="100" value="{{ old('department',$teacher->department) }}" required
                            @error('department') aria-invalid="true" aria-describedby="department-error"
                            @enderror>
                            @error('department')<span class="field-error" id="department-error">{{ $message }}</span>
                            @enderror</div>
                        </div>
                        <p class="muted small">Codes use letters, numbers, hyphens, or underscores and are saved in uppercase.</p>
                        <div class="form-actions">
                            <button class="button" >{{ $teacher->exists ? 'Save changes' : 'Create teacher' }}</button>
                            <a class="button secondary" href="{{ route('teachers.index') }}">Cancel</a>
                        </div>
                    </form>
                </section>
                @endsection
