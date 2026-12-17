<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>El cambio empieza contigo · Change.org</title>
    <meta name="description" content="Plataforma de peticiones ciudadanas. Réplica didáctica de change.org con Laravel y Bootstrap 5.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

<header class="sticky-top bg-white border-bottom">
    <nav class="navbar navbar-expand-lg py-2">
        <div class="container">
            <a class="navbar-brand logo" href="{{ route('home') }}">change<span>.org</span></a>

            <div class="d-flex align-items-center gap-2 d-lg-none">
                <a href="{{ route('peticiones.index') }}" class="btn btn-link text-dark p-1" aria-label="Buscar"><i class="bi bi-search"></i></a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar"
                        aria-controls="collapsibleNavbar" aria-expanded="false" aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="collapsibleNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                    <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.index') }}">Peticiones</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.mine') }}">Mis peticiones</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.peticionesfirmadas') }}">Firmadas</a></li>
                    @endauth
                    <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.index') }}"><i class="bi bi-search me-1"></i>Buscar</a></li>
                </ul>
                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 pb-3 pb-lg-0">
                    <a href="{{ route('peticiones.create') }}" class="btn btn-outline-dark btn-sm px-3">Inicia una petición</a>
                    @auth
                        @if (Auth::user()->role == 2)
                            <a href="{{ route('admin.peticiones.index') }}" class="btn btn-cj-rojo btn-sm px-3">
                                <i class="bi bi-shield-lock me-1"></i>Administración
                            </a>
                        @endif
                    @endauth
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-link text-dark text-decoration-none btn-sm fw-semibold">Register</a>
                        <a href="{{ route('login') }}" class="btn btn-link text-dark text-decoration-none btn-sm fw-semibold">Login</a>
                    @else
                        <span class="small fw-semibold px-2">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-link text-dark text-decoration-none btn-sm fw-semibold">Cerrar sesión</button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>
</header>

<main>
    @if (session('error') || session('success'))
        <div class="container mt-4">
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div>
            @endif
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div>
            @endif
        </div>
    @endif

    @yield('content')
</main>

<footer class="pie pt-5 pb-4">
    <div class="container">
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 gy-4">
            <div class="col">
                <h3 class="fw-bold">Participa</h3>
                <ul class="list-unstyled mb-0">
                    <li class="mb-1"><a href="{{ route('peticiones.create') }}">Inicia una petición</a></li>
                    <li class="mb-1"><a href="{{ route('peticiones.index') }}">Busca por tema</a></li>
                    <li class="mb-1"><a href="{{ route('peticiones.index') }}">Busca peticiones</a></li>
                </ul>
            </div>
            <div class="col">
                <h3 class="fw-bold">Aprende</h3>
                <ul class="list-unstyled mb-0">
                    <li class="mb-1"><a href="#">Guías para peticiones</a></li>
                    <li class="mb-1"><a href="{{ route('peticiones.create') }}">Crea tu petición</a></li>
                    <li class="mb-1"><a href="#">Reúne firmas</a></li>
                </ul>
            </div>
            <div class="col">
                <h3 class="fw-bold">Sobre nosotros</h3>
                <ul class="list-unstyled mb-0">
                    <li class="mb-1"><a href="#">Quiénes somos</a></li>
                    <li class="mb-1"><a href="#">Impacto</a></li>
                    <li class="mb-1"><a href="#">Empleo</a></li>
                </ul>
            </div>
            <div class="col">
                <h3 class="fw-bold">Ayuda y aspectos legales</h3>
                <ul class="list-unstyled mb-0">
                    <li class="mb-1"><a href="#">Centro de ayuda</a></li>
                    <li class="mb-1"><a href="#">Privacidad</a></li>
                    <li class="mb-1"><a href="#">Términos</a></li>
                </ul>
            </div>
            <div class="col">
                <h3 class="fw-bold">Síguenos</h3>
                <ul class="list-unstyled mb-0">
                    <li class="mb-1"><a href="#"><i class="bi bi-instagram me-1"></i>Instagram</a></li>
                    <li class="mb-1"><a href="#"><i class="bi bi-twitter-x me-1"></i>X</a></li>
                    <li class="mb-1"><a href="#"><i class="bi bi-facebook me-1"></i>Facebook</a></li>
                </ul>
            </div>
        </div>
        <hr class="my-4">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 small text-gris">
            <span>&copy; {{ date('Y') }} Change.org · Proyecto de clase hecho con Laravel</span>
            <span><i class="bi bi-globe me-1"></i>Español (España)</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
