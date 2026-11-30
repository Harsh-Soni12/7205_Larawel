@extends('layouts.app')
@section('title','Subjects & allocations')
@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">SUBJECT DIRECTORY</span>
        <h1>Subjects & allocations <span class="title-count">{{ $subjects->total() }}</span>
        </h1>
        <p class="muted">Track which teacher teaches each subject, across every class.</p>
    </div>
    <a class="button" href="{{ route('subjects.create') }}">+ Add subject</a>
</div>
<section class="panel">
    <form class="filters" method="get">
        <div class="grow">
            <label for="q">Search subjects</label>
            <input id="q" name="q" value="{{ request('q') }}" placeholder="Subject name or code" maxlength="150">
        </div>
        <div>
            <label for="class_name">Class</label>
            <select id="class_name" name="class_name">
                <option value="">All classes</option>
                @foreach($classes as $c)<option @selected(request('class_name')===$c)>{{ $c }}</option>
                @endforeach</select>
            </div>
            <div>
                <label for="department">Department</label>
                <select id="department" name="department">
                    <option value="">All departments</option>
                    @foreach($departments as $d)<option @selected(request('department')===$d)>{{ $d }}</option>
                    @endforeach</select>
                </div>
                <div>
                    <label for="teacher_id">Teacher</label>
                    <select id="teacher_id" name="teacher_id">
                        <option value="">All teachers</option>
                        @foreach($teachers as $t)<option value="{{ $t->id }}" @selected((string)request('teacher_id')===(string)$t->id)>{{ $t->name }} ({{ $t->employee_code }})</option>
                        @endforeach</select>
                    </div>
                    <button class="button">Apply</button>
                    <a class="reset" href="{{ route('subjects.index') }}">Reset</a>
                </form>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Subject code</th>
                                <th>Class</th>
                                <th>Assigned teacher</th>
                                <th>Department</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subjects as $subject)<tr>
                            <td>
                                <a class="record-name" href="{{ route('subjects.show',$subject) }}">{{ $subject->subject_name }}</a>
                            </td>
                            <td>
                                <code>{{ $subject->subject_code }}</code>
                            </td>
                            <td>
                                <span class="badge">{{ $subject->class_name }}</span>
                            </td>
                            <td>
                                <a href="{{ route('teachers.show',$subject->teacher) }}">{{ $subject->teacher->name }}</a>
                            </td>
                            <td>{{ $subject->teacher->department }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('subjects.edit',$subject) }}">Edit</a>
                                    <form action="{{ route('subjects.destroy',$subject) }}" method="post" data-confirm="Delete this subject and its allocation?">
                                        @csrf
                                        @method('DELETE')<button class="danger-link">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty<tr>
                        <td colspan="6" class="empty">No subjects found. Add a subject or reset your filters.</td>
                    </tr>
                    @endforelse</tbody>
                </table>
            </div>
            @include('partials.pagination',['records'=>$subjects])</section>
            <p class="muted small">Department refers to the assigned teacher’s department. Selected filters work together.</p>
            @endsection
