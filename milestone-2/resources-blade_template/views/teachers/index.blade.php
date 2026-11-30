@extends('layouts.app')
@section('title','Teachers')
@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">FACULTY DIRECTORY</span>
        <h1>Teachers <span class="title-count">{{ $teachers->total() }}</span>
        </h1>
        <p class="muted">A central place for your faculty and their teaching assignments.</p>
    </div>
    <a class="button" href="{{ route('teachers.create') }}">+ Add teacher</a>
</div>
<section class="panel">
    <form class="filters" method="get">
        <div class="grow">
            <label for="q">Search teachers</label>
            <input id="q" name="q" value="{{ request('q') }}" placeholder="Name or employee code" maxlength="100">
        </div>
        <div>
            <label for="department">Department</label>
            <select name="department" id="department">
                <option value="">All departments</option>
                @foreach($departments as $d)<option @selected(request('department')===$d)>{{ $d }}</option>
                @endforeach</select>
            </div>
            <button class="button">Apply filters</button>
            <a class="reset" href="{{ route('teachers.index') }}">Reset</a>
        </form>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Teacher</th>
                        <th>Employee code</th>
                        <th>Department</th>
                        <th>Contact</th>
                        <th>Subjects</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers as $teacher)<tr>
                    <td>
                        <a class="record-name" href="{{ route('teachers.show',$teacher) }}">{{ $teacher->name }}</a>
                    </td>
                    <td>
                        <code>{{ $teacher->employee_code }}</code>
                    </td>
                    <td>
                        <span class="badge">{{ $teacher->department }}</span>
                    </td>
                    <td>{{ $teacher->email }}<small>{{ $teacher->phone }}</small>
                    </td>
                    <td>{{ $teacher->subjects_count }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('teachers.edit',$teacher) }}">Edit</a>
                            <form method="post" action="{{ route('teachers.destroy',$teacher) }}" data-confirm="Delete this teacher? Teachers with assigned subjects cannot be deleted.">
                                @csrf
                                @method('DELETE')<button class="danger-link">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty<tr>
                <td colspan="6" class="empty">No teachers found. Add a teacher or reset your filters.</td>
            </tr>
            @endforelse</tbody>
        </table>
    </div>
    @include('partials.pagination',['records'=>$teachers])</section>
    @endsection
