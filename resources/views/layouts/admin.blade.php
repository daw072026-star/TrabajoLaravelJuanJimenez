<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración · Change.org</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div id="app">
    <!-- Barra de navegación -->
    <nav class="navbar bg-white admin-navbar">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center gap-4">
                <a class="navbar-brand logo m-0" href="{{ route('home') }}">change<span>.org</span></a>
                <a class="volver" href="{{ url('/') }}">Volver a Inicio</a>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="admin-badge">Panel de administración</span>
                @auth
                    <span class="small fw-semibold">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-dark btn-sm">Cerrar sesión</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Menú lateral -->
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar admin-sidebar">
                <div class="position-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="btn {{ request()->routeIs('admin.peticiones.*') || request()->routeIs('admin.home') ? 'active' : '' }}" href="{{ route('admin.peticiones.index') }}">
                                Peticiones
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn {{ request()->routeIs('admin.categorias.*') ? 'active' : '' }}" href="{{ Route::has('admin.categorias.index') ? route('admin.categorias.index') : '#' }}">
                                Categorías
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ Route::has('admin.users.index') ? route('admin.users.index') : '#' }}">
                                Usuarios
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Contenido principal -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 admin-main">
                @yield('content')
            </main>
        </div>
    </div>
</div>

</body>
</html>
