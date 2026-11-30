<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>
            @yield('title','Overview') · FacultyDesk</title>
            <link rel="stylesheet" href="{{ asset('css/app.css') }}">
            <script defer src="{{ asset('js/app.js') }}">
            </script>
        </head>
        <body>
            <aside class="sidebar">
                <a class="brand" href="{{ route('dashboard') }}">
                    <span class="logo">F</span> FacultyDesk</a>
                    <div class="workspace">ACADEMIC WORKSPACE</div>
                    <nav>
                        @if(auth()->user()->isAdmin())<a class="{{ request()->routeIs('dashboard')?'active':'' }}" href="{{ route('dashboard') }}">◈ <span>Overview</span>
                    </a>
                    <a class="{{ request()->routeIs('teachers.*')?'active':'' }}" href="{{ route('teachers.index') }}">♙ <span>Teachers</span>
                    </a>
                    <a class="{{ request()->routeIs('subjects.*')?'active':'' }}" href="{{ route('subjects.index') }}">▤ <span>Subjects & allocations</span>
                    </a>
                    <a class="{{ request()->routeIs('students.*')?'active':'' }}" href="{{ route('students.index') }}">♙ <span>Students</span>
                    </a>
                    @else<a class="active" href="{{ route(auth()->user()->role === 'student' ? 'student.dashboard' : 'teacher.dashboard') }}">◈ <span>My dashboard</span>
                </a>
                @endif</nav>
                <div class="sidebar-note">
                    <span class="status-dot">
                    </span> {{ auth()->user()->isAdmin() ? 'College administration' : (auth()->user()->role === 'student' ? 'Student workspace' : 'Teacher workspace') }}<br>
                    <small>Teacher & Subject Allocation System</small>
                </div>
            </aside>
            <div class="main">
                <header>
                    <span>Academic management / <strong>
                        @yield('title','Overview')</strong>
                    </span>
                    <div class="account">
                        <span class="avatar">{{ substr(auth()->user()->name,0,1) }}</span>
                        <span>{{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="post">
                            @csrf<button class="text-button">Sign out</button>
                        </form>
                    </div>
                </header>
                <main>
                    @if(session('success'))<div class="alert success" role="status">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))<div class="alert error" role="alert">{{ session('error') }}</div>
                    @endif
                    @if($errors->any())<div class="alert error" role="alert">
                    <strong>Please check the following:</strong>
                    <ul>
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>
                        @endforeach</ul>
                    </div>
                    @endif
                    @yield('content')</main>
                    <footer>FacultyDesk <span>Teacher & Subject Allocation System · Laravel</span>
                    </footer>
                </div>
            </body>
        </html>
