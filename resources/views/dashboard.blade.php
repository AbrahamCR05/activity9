<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body style="background: #f0f4f8; min-height: 100vh;">

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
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

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">📊 Panel de Control</h4>
                </div>
                <div class="card-body">
                    <h2>¡Hola, {{ auth()->user()->name }}! 👋</h2>
                    <p class="text-muted">Has iniciado sesión correctamente. Bienvenido a tu dashboard.</p>
                    <hr>
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card bg-primary text-white text-center p-3">
                                <h5>Tu correo</h5>
                                <p>{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-warning text-white text-center p-3">
                                <h5>Miembro desde</h5>
                                <p>{{ auth()->user()->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-info text-white text-center p-3">
                                <h5>Estado</h5>
                                <p>✅ Activo</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>