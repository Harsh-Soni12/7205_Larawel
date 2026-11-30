@extends('layouts.app')
@section('title','Students')
@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">STUDENT DIRECTORY</span>
        <h1>Students</h1>
        <p class="muted">Manage student profiles, classes and portal access.</p>
    </div>
    <a class="button" href="{{ route('students.create') }}">+ Add student</a>
</div>
<section class="panel">
    <form method="get" class="filters">
        <div class="grow">
            <label for="q">Search students</label>
            <input id="q" name="q" value="{{ request('q') }}" placeholder="Name, enrollment code or class" maxlength="100">
        </div>
        <button class="button">Search</button>
        <a href="{{ route('students.index') }}">Reset</a>
    </form>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Enrollment</th>
                    <th>Class</th>
                    <th>Login email</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)<tr>
                <td>{{ $student->user->name }}</td>
                <td>{{ $student->enrollment_code }}</td>
                <td>{{ $student->class_name }}</td>
                <td>{{ $student->user->email }}</td>
                <td>{{ $student->user->is_active ? 'Enabled' : 'Disabled' }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('students.edit',$student) }}">Edit</a>
                        <form method="post" action="{{ route('students.destroy',$student) }}" data-confirm="Delete this student and their login account?">
                            @csrf
                            @method('DELETE')<button class="danger-link">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty<tr>
            <td colspan="6" class="empty">No students found.</td>
        </tr>
        @endforelse</tbody>
    </table>
</div>
@include('partials.pagination',['records'=>$students])</section>
@endsection
