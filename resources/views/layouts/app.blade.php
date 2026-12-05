<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
</head>
<body>

    <!-- Navbar -->
    <nav>
        <a href="{{ route('students.index') }}">Students</a> |
        <a href="{{ route('courses.index') }}">Courses</a>
    </nav>

    <hr>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <hr>

    <!-- Footer -->
    <footer>
        <p>&copy; {{ date('Y') }} Student Management System</p>
    </footer>

</body>
</html>