@extends('layouts.public')
@section('content')

    {{-- ===== HERO ===== --}}
    <section class="hero text-center">
        <div class="container">
            <h1 class="mb-2">El cambio empieza<br class="d-none d-md-inline"> contigo<span class="punto">.</span></h1>
            <p class="text-gris small mb-4">Te ayudamos a lograr el cambio que quieres ver en tu barrio, tu ciudad o el mundo.</p>

            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-5">
                    <form action="{{ route('peticiones.create') }}" method="GET">
                        <label for="tituloRapido" class="form-label fw-semibold small">Iniciar una petición para...</label>
                        <div class="caja-inicio d-flex align-items-end gap-2 text-start">
                            <textarea id="tituloRapido" name="titulo" rows="2" class="form-control"
                                      placeholder="Ej.: conseguir más zonas verdes en mi barrio"></textarea>
                            <button type="submit" class="btn btn-cj-amarillo btn-flecha flex-shrink-0" aria-label="Continuar">
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </form>
                    <a href="{{ route('peticiones.create') }}" class="d-inline-block mt-3 small text-dark">Ya tengo el borrador de mi petición <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

            <h2 class="h6 fw-bold mt-5 mb-4">Conoce a personas que están transformando sus comunidades.</h2>
            <div class="carrusel-movil px-1">
                <a href="{{ route('peticiones.index') }}" class="persona text-decoration-none text-dark">
                    <img src="{{ asset('img/persona-1.svg') }}" alt="Lucía, autora de una petición">
                    <div class="estado"><span class="punto-rojo"></span><strong>Tendencia</strong><br><span class="text-gris">48.215 firmas</span></div>
                </a>
                <a href="{{ route('peticiones.index') }}" class="persona text-decoration-none text-dark">
                    <img src="{{ asset('img/persona-2.svg') }}" alt="Daniel, autor de una petición">
                    <div class="estado"><span class="punto-rojo"></span><strong>¡Victoria!</strong><br><span class="text-gris">31.904 firmas</span></div>
                </a>
                <a href="{{ route('peticiones.index') }}" class="persona text-decoration-none text-dark">
                    <img src="{{ asset('img/persona-3.svg') }}" alt="Antonio, autor de una petición">
                    <div class="estado"><span class="punto-rojo"></span><strong>¡Victoria!</strong><br><span class="text-gris">12.377 firmas</span></div>
                </a>
                <a href="{{ route('peticiones.index') }}" class="persona text-decoration-none text-dark">
                    <img src="{{ asset('img/persona-4.svg') }}" alt="Samuel, autor de una petición">
                    <div class="estado"><span class="punto-rojo"></span><strong>Tendencia</strong><br><span class="text-gris">9.630 firmas</span></div>
                </a>
                <a href="{{ route('peticiones.index') }}" class="persona text-decoration-none text-dark">
                    <img src="{{ asset('img/persona-5.svg') }}" alt="Marta, autora de una petición">
                    <div class="estado"><span class="punto-rojo"></span><strong>Tendencia</strong><br><span class="text-gris">22.081 firmas</span></div>
                </a>
            </div>
        </div>
    </section>

    {{-- ===== CÓMO FUNCIONA ===== --}}
    <section class="seccion text-center">
        <div class="container">
            <h2 class="h3 mb-4 mb-md-5">Crear una petición es muy fácil</h2>
            <div class="row pasos gy-4 justify-content-center">
                <div class="col-12 col-md-4 col-lg-3">
                    <div class="paso-num">1</div>
                    <h3 class="h6 fw-bold mb-1">Crea tu petición en dos minutos</h3>
                    <p class="small text-gris mb-0">Cientos de nuevas peticiones cada día</p>
                </div>
                <div class="col-12 col-md-4 col-lg-3">
                    <div class="paso-num">2</div>
                    <h3 class="h6 fw-bold mb-1">Consigue el apoyo de tu comunidad</h3>
                    <p class="small text-gris mb-0">Miles de firmas diarias</p>
                </div>
                <div class="col-12 col-md-4 col-lg-3">
                    <div class="paso-num">3</div>
                    <h3 class="h6 fw-bold mb-1">Llega a quien puede tomar la decisión</h3>
                    <p class="small text-gris mb-0">Notificamos a los responsables</p>
                </div>
            </div>

            <div class="row justify-content-center mt-4">
                <div class="col-12 col-md-6 col-lg-4">
                    <button class="btn btn-outline-dark w-100 d-flex justify-content-between align-items-center text-start small"
                            type="button" data-bs-toggle="collapse" data-bs-target="#consejos" aria-expanded="false" aria-controls="consejos">
                        Lee nuestros consejos para crear una petición <i class="bi bi-chevron-down ms-2"></i>
                    </button>
                    <div class="collapse" id="consejos">
                        <ul class="list-group list-group-flush text-start mt-2 small">
                            <li class="list-group-item"><i class="bi bi-check2 text-rojo me-2"></i>Elige un título corto y claro.</li>
                            <li class="list-group-item"><i class="bi bi-check2 text-rojo me-2"></i>Dirige la petición a quien puede decidir.</li>
                            <li class="list-group-item"><i class="bi bi-check2 text-rojo me-2"></i>Cuenta tu historia en primera persona.</li>
                            <li class="list-group-item"><i class="bi bi-check2 text-rojo me-2"></i>Añade una imagen que llame la atención.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== APOYA CAUSAS QUE TE IMPORTAN ===== --}}
    <section class="pb-5">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                <div>
                    <h2 class="h1 mb-1">Apoya causas que te importan</h2>
                    <p class="small mb-0">Encuentra peticiones que afectan a tu comunidad.</p>
                </div>
                <a href="{{ route('peticiones.index') }}" class="btn btn-outline-dark align-self-start align-self-md-center">Ver todos los temas</a>
            </div>

            <div class="d-flex gap-2 mb-3 overflow-auto pb-1">
                <a href="{{ route('peticiones.index') }}" class="btn btn-tema">Sanidad <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('peticiones.index') }}" class="btn btn-tema">Animales <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('peticiones.index') }}" class="btn btn-tema">Medio ambiente <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('peticiones.index') }}" class="btn btn-tema">Educación <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('peticiones.index') }}" class="btn btn-tema">Movilidad <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="row g-3 fila-scroll">
                <div class="col-10 col-sm-6 col-lg-3">
                    <a href="{{ route('peticiones.index') }}" class="tarjeta-causa">
                        <img src="{{ asset('img/carril-bici.svg') }}" alt="Ilustración de un carril bici en la ciudad">
                        <div class="capa"><div class="raya"></div>
                            <h3>Un carril bici seguro que conecte todos los barrios de Logroño</h3>
                            <small><i class="bi bi-pen"></i> 48.215 firmas</small></div>
                    </a>
                </div>
                <div class="col-10 col-sm-6 col-lg-3">
                    <a href="{{ route('peticiones.index') }}" class="tarjeta-causa">
                        <img src="{{ asset('img/colegio.svg') }}" alt="Ilustración de un colegio con mucho calor">
                        <div class="capa"><div class="raya"></div>
                            <h3>Climatización en las aulas: no se puede aprender a 35 grados</h3>
                            <small><i class="bi bi-pen"></i> 22.081 firmas</small></div>
                    </a>
                </div>
                <div class="col-10 col-sm-6 col-lg-3">
                    <a href="{{ route('peticiones.index') }}" class="tarjeta-causa">
                        <img src="{{ asset('img/protectora.svg') }}" alt="Ilustración de un perro">
                        <div class="capa"><div class="raya"></div>
                            <h3>Más recursos para la protectora de animales de mi pueblo</h3>
                            <small><i class="bi bi-pen"></i> 12.377 firmas</small></div>
                    </a>
                </div>
                <div class="col-10 col-sm-6 col-lg-3">
                    <a href="{{ route('peticiones.index') }}" class="tarjeta-causa">
                        <img src="{{ asset('img/autobus.svg') }}" alt="Ilustración de un autobús en una carretera rural">
                        <div class="capa"><div class="raya"></div>
                            <h3>Que vuelva el autobús diario a los pueblos de la sierra</h3>
                            <small><i class="bi bi-pen"></i> 9.630 firmas</small></div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== MISIÓN ===== --}}
    <section class="pb-5" id="comunidad">
        <div class="container">
            <div class="bloque-comunidad">
                <div class="row align-items-center gy-4">
                    <div class="col-12 col-md-6">
                        <h2 class="h1 mb-3">Impulsado por personas,<br> no por beneficios</h2>
                        <p class="mb-4">Somos una plataforma independiente financiada por quienes la usan: sin anuncios, sin accionistas y sin intereses particulares.</p>
                        <a href="#" class="btn btn-outline-dark px-4">Contribuir</a>
                    </div>
                    <div class="col-12 col-md-6 text-center">
                        <img src="{{ asset('img/comunidad.svg') }}" alt="Ilustración de tres personas sujetando carteles">
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
