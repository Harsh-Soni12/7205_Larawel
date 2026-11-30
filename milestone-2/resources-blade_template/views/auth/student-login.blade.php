<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Student sign in · FacultyDesk</title>
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
    <body class="login-page">
        <div class="login-intro">
            <div class="brand">
                <span class="logo">F</span> FacultyDesk</div>
                <span class="eyebrow">STUDENT WORKSPACE</span>
                <h1>Your class.<br>Your subjects.<br>Your teachers.</h1>
                <p>See your profile and the subjects assigned to your class.</p>
            </div>
            <main class="login-card">
                <span class="eyebrow">WELCOME BACK</span>
                <h2>Student sign in</h2>
                <p class="muted">Use the account provided by your administrator.</p>
                @if($errors->any())<div class="alert error" role="alert">{{ $errors->first() }}</div>
                @endif<form method="post" action="{{ route('student.login.store') }}">
                @csrf<label for="email">Email address</label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}" autocomplete="username" autofocus>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
                <button class="button wide">Sign in →</button>
            </form>
            <p>
                <a href="{{ route('login') }}">Administrator sign in</a> · <a href="{{ route('teacher.login') }}">Teacher sign in</a>
            </p>
        </main>
    </body>
</html>
