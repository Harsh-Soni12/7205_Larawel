@extends('layouts.app')
@section('title','My dashboard')
@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">TEACHER WORKSPACE</span>
        <h1>Welcome, {{ $teacher->name }}.</h1>
        <p class="muted">Your profile and current subject assignments, in one place.</p>
    </div>
    <span class="badge">{{ $teacher->employee_code }}</span>
</div>
<div class="stats">
    <div class="stat">
        <span>Assigned subjects</span>
        <strong>{{ $subjectCount }}</strong>
        <small>Your current allocations</small>
    </div>
    <div class="stat">
        <span>Classes</span>
        <strong>{{ $classCount }}</strong>
        <small>Classes you teach</small>
    </div>
</div>
<section class="panel detail-panel">
    <h2>My profile</h2>
    <dl>
        <dt>Employee code</dt>
        <dd>{{ $teacher->employee_code }}</dd>
        <dt>Department</dt>
        <dd>{{ $teacher->department }}</dd>
        <dt>Contact email</dt>
        <dd>{{ $teacher->email }}</dd>
        <dt>Phone</dt>
        <dd>{{ $teacher->phone }}</dd>
        <dt>Login email</dt>
        <dd>{{ auth()->user()->email }}</dd>
    </dl>
    <p class="muted small">To change your profile, password, or allocations, contact your administrator.</p>
</section>
<section class="panel">
    <div class="panel-heading">
        <h2>My assigned subjects</h2>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Subject code</th>
                    <th>Subject</th>
                    <th>Class</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $subject)<tr>
                <td>
                    <code>{{ $subject->subject_code }}</code>
                </td>
                <td>{{ $subject->subject_name }}</td>
                <td>
                    <span class="badge">{{ $subject->class_name }}</span>
                </td>
            </tr>
            @empty<tr>
            <td colspan="3" class="empty">No subjects assigned yet. Contact your administrator for allocation updates.</td>
        </tr>
        @endforelse</tbody>
    </table>
</div>
@include('partials.pagination',['records'=>$subjects])</section>
@endsection
