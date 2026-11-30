@extends('layouts.app')
@section('title', $subject->exists ? 'Edit subject' : 'Add subject')
@section('content')
<a class="back-link" href="{{ route('subjects.index') }}">← Back to subjects</a>
<div class="page-heading">
    <div>
        <span class="eyebrow">SUBJECT ALLOCATION</span>
        <h1>{{ $subject->exists ? 'Edit subject' : 'Add subject' }}</h1>
        <p class="muted">All fields are required. Codes must be unique.</p>
    </div>
</div>
<section class="panel form-panel">
    <form method="post" action="{{ $subject->exists ? route('subjects.update',$subject) : route('subjects.store') }}">
        @csrf
        @if($subject->exists)
        @method('PUT')
        @endif<div class="form-grid">
        <div>
            <label for="subject_code">Subject code <span class="required">*</span>
            </label>
            <input id="subject_code" name="subject_code" type="text" maxlength="30" value="{{ old('subject_code',$subject->subject_code) }}" required
            @error('subject_code') aria-invalid="true" aria-describedby="subject_code-error"
            @enderror>
            @error('subject_code')<span class="field-error" id="subject_code-error">{{ $message }}</span>
            @enderror</div>
            <div>
                <label for="subject_name">Subject name <span class="required">*</span>
                </label>
                <input id="subject_name" name="subject_name" type="text" maxlength="150" value="{{ old('subject_name',$subject->subject_name) }}" required
                @error('subject_name') aria-invalid="true" aria-describedby="subject_name-error"
                @enderror>
                @error('subject_name')<span class="field-error" id="subject_name-error">{{ $message }}</span>
                @enderror</div>
                <div>
                    <label for="class_name">Class <span class="required">*</span>
                    </label>
                    <input id="class_name" name="class_name" type="text" maxlength="60" value="{{ old('class_name',$subject->class_name) }}" required
                    @error('class_name') aria-invalid="true" aria-describedby="class_name-error"
                    @enderror>
                    @error('class_name')<span class="field-error" id="class_name-error">{{ $message }}</span>
                    @enderror</div>
                    <div>
                        <label for="teacher_id">Assigned teacher <span class="required">*</span>
                        </label>
                        <select id="teacher_id" name="teacher_id" required>
                            <option value="">Select a teacher</option>
                            @foreach($teachers as $t)<option value="{{ $t->id }}" @selected((string)old('teacher_id',$subject->teacher_id)===(string)$t->id)>{{ $t->name }} · {{ $t->employee_code }} · {{ $t->department }}</option>
                            @endforeach</select>
                            @error('teacher_id')<span class="field-error">{{ $message }}</span>
                            @enderror</div>
                        </div>
                        <p class="muted small">Codes use letters, numbers, hyphens, or underscores and are saved in uppercase.</p>
                        @if($teachers->isEmpty())<div class="alert error">Add a teacher before creating a subject. <a href="{{ route('teachers.create') }}">Add teacher →</a>
                    </div>
                    @endif<div class="form-actions">
                    <button class="button" @disabled($teachers->isEmpty())>{{ $subject->exists ? 'Save changes' : 'Create subject' }}</button>
                    <a class="button secondary" href="{{ route('subjects.index') }}">Cancel</a>
                </div>
            </form>
        </section>
        @endsection
