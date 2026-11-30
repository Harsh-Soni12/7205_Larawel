@extends('layouts.app')
@section('title','Overview')
@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">YOUR ACADEMIC WORKSPACE</span>
        <h1>A clearer view of your faculty.</h1>
        <p class="muted">Manage teachers, organize subjects, and keep every allocation in place.</p>
    </div>
    <a class="button" href="{{ route('subjects.create') }}">+ Allocate a subject</a>
</div>
<div class="stats">
    @foreach([['Teachers',$teacherCount,'Faculty members'],['Subjects',$subjectCount,'Assigned subjects'],['Departments',$departmentCount,'Academic departments'],['Classes',$classCount,'Classes with subjects']] as [$label,$value,$caption])<div class="stat">
    <span>{{ $label }}</span>
    <strong>{{ $value }}</strong>
    <small>{{ $caption }}</small>
</div>
@endforeach</div>
<div class="dashboard-grid">
    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Recent allocations</h2>
                <p class="muted small">The latest subjects added to your workspace</p>
            </div>
            <a href="{{ route('subjects.index') }}">View all →</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Class</th>
                        <th>Teacher</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent as $subject)<tr>
                    <td>
                        <a class="record-name" href="{{ route('subjects.show',$subject) }}">{{ $subject->subject_name }}</a>
                        <small>{{ $subject->subject_code }}</small>
                    </td>
                    <td>
                        <span class="badge">{{ $subject->class_name }}</span>
                    </td>
                    <td>{{ $subject->teacher->name }}</td>
                </tr>
                @empty<tr>
                <td colspan="3" class="empty">No subjects yet. Allocate your first subject to get started.</td>
            </tr>
            @endforelse</tbody>
        </table>
    </div>
</section>
<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Teaching workload</h2>
            <p class="muted small">Subjects assigned per teacher</p>
        </div>
    </div>
    <div class="workloads">
        @forelse($workload as $teacher)<div class="workload">
        <div>
            <a class="record-name" href="{{ route('teachers.show',$teacher) }}">{{ $teacher->name }}</a>
            <small>{{ $teacher->department }}</small>
        </div>
        <span class="count">{{ $teacher->subjects_count }}</span>
    </div>
    @empty<p class="muted">Add teachers to see their workload.</p>
    @endforelse</div>
</section>
</div>
<div class="callout">
    <div>
        <h2>Good records make better planning.</h2>
        <p>Keep teacher contact details current and review allocations before each term.</p>
    </div>
    <a class="button secondary" href="{{ route('teachers.create') }}">+ Add a teacher</a>
</div>
@endsection
