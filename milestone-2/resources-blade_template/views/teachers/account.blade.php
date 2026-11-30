@extends('layouts.app')
@section('title','Teacher login account')
@section('content')
<a class="back-link" href="{{ route('teachers.show',$teacher) }}">← Back to teacher</a>
<div class="page-heading">
    <div>
        <span class="eyebrow">{{ $teacher->employee_code }}</span>
        <h1>{{ $account ? 'Manage teacher login' : 'Create teacher login' }}</h1>
        <p class="muted">{{ $teacher->name }} · Teachers can view their own profile and allocations.</p>
    </div>
</div>
<section class="panel form-panel">
    <form method="post" action="{{ route('teachers.account.update',$teacher) }}">
        @csrf
        @method('PUT')<div class="form-grid">
        <div>
            <label for="email">Login email *</label>
            <input type="email" id="email" name="email" required maxlength="150" value="{{ old('email',$account?->email ?? $teacher->email) }}" autocomplete="off">
        </div>
        <div>
            <label for="is_active">Account status *</label>
            <select id="is_active" name="is_active" required>
                <option value="1" @selected((string)old('is_active',$account ? (int)$account->is_active : 1)==='1')>Enabled</option>
                <option value="0" @selected((string)old('is_active',$account ? (int)$account->is_active : 1)==='0')>Disabled</option>
            </select>
        </div>
        <div>
            <label for="password">{{ $account ? 'New password (optional)' : 'Password *' }}</label>
            <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" @required(!$account)>
        </div>
        <div>
            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" @required(!$account)>
        </div>
    </div>
    <p class="muted small">Use 8–72 characters.
        @if($account)Leave both password fields empty to retain the current password.
        @endif Login email must be unique across administrator and teacher accounts. Disabling an account also blocks its existing sessions from viewing the dashboard.</p>
        <div class="form-actions">
            <button class="button">Save teacher login</button>
            <a class="button secondary" href="{{ route('teachers.show',$teacher) }}">Cancel</a>
        </div>
    </form>
</section>
@endsection
