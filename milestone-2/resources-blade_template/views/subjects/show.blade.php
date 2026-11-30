@extends('layouts.app')
@section('title','Subject details')
@section('content')
<a class="back-link" href="{{ route('subjects.index') }}">← Back to subjects</a>
<div class="page-heading">
    <div>
        <span class="eyebrow">{{ $subject->subject_code }}</span>
        <h1>{{ $subject->subject_name }}</h1>
        <p class="muted">{{ $subject->class_name }}</p>
    </div>
    <a class="button" href="{{ route('subjects.edit',$subject) }}">Edit allocation</a>
</div>
<section class="panel detail-panel">
    <h2>Allocation details</h2>
    <dl>
        <dt>Subject code</dt>
        <dd>{{ $subject->subject_code }}</dd>
        <dt>Class</dt>
        <dd>{{ $subject->class_name }}</dd>
        <dt>Assigned teacher</dt>
        <dd>
            <a href="{{ route('teachers.show',$subject->teacher) }}">{{ $subject->teacher->name }} ({{ $subject->teacher->employee_code }})</a>
        </dd>
        <dt>Department</dt>
        <dd>{{ $subject->teacher->department }}</dd>
    </dl>
</section>
@endsection
