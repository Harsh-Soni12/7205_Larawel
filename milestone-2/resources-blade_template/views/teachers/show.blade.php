@extends('layouts.app')
@section('title','Teacher details')
@section('content')
<a class="back-link" href="{{ route('teachers.index') }}">← Back to teachers</a>
<div class="page-heading">
    <div>
        <span class="eyebrow">{{ $teacher->employee_code }}</span>
        <h1>{{ $teacher->name }}</h1>
        <p class="muted">{{ $teacher->department }}</p>
    </div>
    <a class="button" href="{{ route('teachers.edit',$teacher) }}">Edit teacher</a>
</div>
<section class="panel detail-panel">
    <h2>Contact information</h2>
    <dl>
        <dt>Email address</dt>
        <dd>{{ $teacher->email }}</dd>
        <dt>Phone number</dt>
        <dd>{{ $teacher->phone }}</dd>
        <dt>Department</dt>
        <dd>{{ $teacher->department }}</dd>
    </dl>
</section>
<section class="panel">
    <div class="panel-heading">
        <h2>Assigned subjects ({{ $teacher->subjects->count() }})</h2>
        <a href="{{ route('subjects.index',['teacher_id'=>$teacher->id]) }}">View in directory →</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Subject</th>
                    <th>Class</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teacher->subjects as $s)<tr>
                <td>{{ $s->subject_code }}</td>
                <td>
                    <a href="{{ route('subjects.show',$s) }}">{{ $s->subject_name }}</a>
                </td>
                <td>{{ $s->class_name }}</td>
            </tr>
            @empty<tr>
            <td colspan="3" class="empty">No subjects assigned to this teacher.</td>
        </tr>
        @endforelse</tbody>
    </table>
</div>
</section>
<section class="panel detail-panel">
    <h2>Teacher login</h2>
    <p class="muted">
        @if($teacher->loginAccount){{ $teacher->loginAccount->email }} · {{ $teacher->loginAccount->is_active ? 'Enabled' : 'Disabled' }}@elseNo login account has been created for this teacher.
        @endif</p>
        <a class="button secondary" href="{{ route('teachers.account.edit',$teacher) }}">{{ $teacher->loginAccount ? 'Manage login' : 'Create teacher login' }}</a>
    </section>
    @endsection
