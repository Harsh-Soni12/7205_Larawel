<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>{{ $teacherLogin ? 'Teacher sign in' : 'Administrator sign in' }} · FacultyDesk</title>
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
    <body class="login-page">
        <div class="login-intro">
            <div class="brand">
                <span class="logo">F</span> FacultyDesk</div>
                <span class="eyebrow">ACADEMIC ADMINISTRATION</span>
                <h1>Every teacher.<br>Every subject.<br>One clear view.</h1>
                <p>A simple workspace to manage faculty records and keep subject allocations organized.</p>
                <div class="login-tag">Teacher & Subject Allocation System</div>
            </div>
            <main class="login-card">
                <span class="eyebrow">WELCOME BACK</span>
                <h2>{{ $teacherLogin ? 'Teacher sign in' : 'Administrator sign in' }}</h2>
                <p class="muted">{{ $teacherLogin ? 'View your profile and the subjects assigned to you.' : 'Use your administrator account to manage the portal.' }}</p>
                @if($errors->any())<div class="alert error" role="alert">{{ $errors->first() }}</div>
                @endif<form method="post" action="{{ route($teacherLogin ? 'teacher.login.store' : 'login.store') }}">
                @csrf<label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
                <button class="button wide">Sign in →</button>
            </form>
            <p class="muted small">Accounts are provided by your college administrator.</p>
            <p>
                <a href="{{ route($teacherLogin ? 'login' : 'teacher.login') }}">{{ $teacherLogin ? 'Administrator sign in →' : 'Teacher / user sign in →' }}</a>
            </p>
            <p>
                <a href="{{ route('student.login') }}">Student sign in →</a>
            </p>
        </main>
    </body>
</html>
