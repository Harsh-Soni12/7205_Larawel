@extends('layouts.app')
@section('title','Student dashboard')
@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">STUDENT WORKSPACE</span>
        <h1>Welcome, {{ auth()->user()->name }}.</h1>
        <p class="muted">Your class subjects and assigned teachers, in one place.</p>
    </div>
    <span class="badge">{{ $student->class_name }}</span>
</div>
<div class="stats">
    <div class="stat">
        <span>Class subjects</span>
        <strong>{{ $subjectCount }}</strong>
    </div>
    <div class="stat">
        <span>Assigned teachers</span>
        <strong>{{ $teacherCount }}</strong>
    </div>
</div>
<section class="panel detail-panel">
    <h2>My profile</h2>
    <dl>
        <dt>Enrollment code</dt>
        <dd>{{ $student->enrollment_code }}</dd>
        <dt>Class</dt>
        <dd>{{ $student->class_name }}</dd>
        <dt>Login email</dt>
        <dd>{{ auth()->user()->email }}</dd>
    </dl>
    <p class="muted small">Contact your administrator to update your profile or password.</p>
</section>
<section class="panel">
    <div class="panel-heading">
        <h2>Subjects for {{ $student->class_name }}</h2>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Subject</th>
                    <th>Assigned teacher</th>
                    <th>Department</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $subject)<tr>
                <td>{{ $subject->subject_code }}</td>
                <td>{{ $subject->subject_name }}</td>
                <td>{{ $subject->teacher->name }}</td>
                <td>{{ $subject->teacher->department }}</td>
            </tr>
            @empty<tr>
            <td colspan="4" class="empty">No subjects allocated to your class yet.</td>
        </tr>
        @endforelse</tbody>
    </table>
</div>
@include('partials.pagination',['records'=>$subjects])</section>
@endsection
