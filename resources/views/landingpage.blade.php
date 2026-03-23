<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body style="background: linear-gradient(135deg, #667eea, #764ba2); min-height: 100vh;">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">Activity 9</a>
        <div class="navbar-nav ms-auto">
            @guest
                <a class="nav-link" href="{{ route('login') }}">Login</a>
                <a class="nav-link" href="{{ route('register') }}">Registrarse</a>
            @else
                <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link text-white">Logout</button>
                </form>
            @endguest
        </div>
    </div>
</nav>

<div class="container text-center text-white" style="margin-top: 120px;">
    <h1 class="display-3 fw-bold">🌐 Bienvenido a Activity 9</h1>
    <p class="lead mt-3">Esta es la página pública. Inicia sesión o regístrate para acceder al sistema.</p>
    <div class="mt-4">
        <a href="{{ route('login') }}" class="btn btn-light btn-lg me-3">Iniciar Sesión</a>
        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Registrarse</a>
    </div>
</div>

</body>
</html>