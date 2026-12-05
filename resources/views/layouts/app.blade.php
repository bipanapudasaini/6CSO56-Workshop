
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
</head>
<body>

    <!-- Navbar -->
    @include('components.navbar')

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
