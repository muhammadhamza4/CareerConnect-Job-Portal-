<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CareerConnect')</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Navbar similar to core PHP home page */
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f8f9fa; color: #333; }
        .navbar-custom {
            background-color: #002B5B;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-custom a {
            color: #fff;
            text-decoration: none;
            margin-left: 20px;
            font-weight: bold;
            font-size: 16px;
        }
        .navbar-custom a:hover { color: #00B4D8; }
        .navbar-brand {
            font-weight: 700;
            font-size: 28px;
            color: #fff;
            display: flex;
            align-items: center;
        }
        .navbar-brand img { height: 40px; margin-right: 10px; }

        footer { background-color: #002B5B; color: #fff; text-align: center; padding: 15px 0; margin-top: 50px; }

        /* Containers for forms */
        .form-container {
            max-width: 500px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        .btn-primary { background-color: #0d6efd; color: white; }
        .btn-primary:hover { background-color: #0b5ed7; color: white; }
        .btn-success { background-color: #198754; color: white; }
        .btn-danger { background-color: #dc3545; color: white; }
    </style>

    @yield('styles')
</head>
<body>

<!-- Navbar -->
<header class="navbar-custom">
    <a class="navbar-brand" href="{{ url('/') }}">
        <img src="https://www.clipartmax.com/png/middle/112-1123972_top-language-jobs-el-portal-de-seleccion-y-captacion-finding-clipart-transparent.png" alt="CareerConnect Logo">
        CareerConnect
    </a>

    <nav>
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ url('/jobs') }}">Jobs</a>
        <!-- <a href="{{ url('/jobs/create') }}">Post Job</a> -->
        <a href="{{ url('/dashboard') }}">Dashboard</a>
        <a href="{{ url('/contact') }}">Contact</a>
        <a href="{{ url('/admin/login') }}">Admin</a>
        @if(session('user_id'))
            <a href="{{ url('/logout') }}">Logout</a>
        @else
            <a href="{{ url('/login') }}">Login</a>
            <a href="{{ url('/register') }}">Register</a>
        @endif
    </nav>
</header>

<div class="container mt-4">
    @yield('content')
</div>

<footer>
    &copy; {{ date('Y') }} CareerConnect | Project By Hamza
</footer>

@yield('scripts')
</body>
</html>
