@extends('layouts.public')
@section('content')
    @php
        // Ilustraciones de muestra para cada petición
        $ilustraciones = ['carril-bici.svg', 'colegio.svg', 'protectora.svg', 'autobus.svg', 'rio.svg', 'biblioteca.svg', 'bosque.svg', 'salud.svg'];
    @endphp

    <section class="pt-4 pt-md-5 pb-4 text-center">
        <div class="container">
            <h1 class="titulo-grande mb-2">{{ $titulo ?? 'Descubrir peticiones' }}</h1>
            <p class="text-gris mb-4">{{ $subtitulo ?? 'Explora las peticiones y encuentra las que te interesan.' }}</p>
            <div class="row justify-content-center">
                <div class="col-12 col-md-9 col-lg-6">
                    <form class="buscador d-flex gap-2" role="search" id="formBuscar">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                            <input type="search" class="form-control border-start-0 ps-0" id="campoBuscar" placeholder="Buscar peticiones" aria-label="Buscar peticiones">
                        </div>
                        <button class="btn btn-cj-amarillo px-3 px-md-4" type="submit">Buscar</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <div class="container pb-5">
        <section class="mb-5">
            <h2 class="h5 mb-3">Explorar</h2>
            <div class="row g-3">
                <div class="col-4">
                    <a href="#listado" class="card tarjeta-explorar h-100 text-center py-3 px-1">
                        <i class="bi bi-geo-alt"></i><span class="small fw-semibold mt-1">Cerca de ti</span>
                    </a>
                </div>
                <div class="col-4">
                    <a href="#listado" class="card tarjeta-explorar h-100 text-center py-3 px-1">
                        <i class="bi bi-graph-up-arrow"></i><span class="small fw-semibold mt-1">Populares</span>
                    </a>
                </div>
                <div class="col-4">
                    <a href="#listado" class="card tarjeta-explorar h-100 text-center py-3 px-1">
                        <i class="bi bi-trophy"></i><span class="small fw-semibold mt-1">Victorias</span>
                    </a>
                </div>
            </div>
        </section>

        <section id="listado">
            <h2 class="h5 mb-3">Peticiones destacadas por la comunidad</h2>

            @if ($peticiones->count())
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3" id="gridPeticiones">
                    @foreach ($peticiones as $petition)
                        <div class="col">
                            <article class="card tarjeta-peticion h-100">
                                <div class="position-relative">
                                    {{-- Imagen: cuando exista la relación files() se puede usar asset('/peticiones/'.$petition->files()->first()->name) --}}
                                    <img src="{{ $petition->imagen ? asset('img/peticiones/'.$petition->imagen) : asset('img/'.$ilustraciones[$loop->index % 8]) }}" class="card-img-top" alt="{{ $petition->titulo }}">
                                    <span class="icono-ir"><i class="bi bi-arrow-right"></i></span>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    @if ($petition->estado === 'aceptada')
                                        <span class="patrocinio mb-1"><span class="punto-verde"></span>¡Victoria!</span>
                                    @else
                                        <span class="patrocinio mb-1"><span class="punto-rojo"></span>Pendiente</span>
                                    @endif
                                    <h3 class="card-title"><a href="{{ route('peticiones.show', $petition->id) }}">{{ $petition->titulo }}</a></h3>
                                    <p class="small text-gris mb-3">{{ \Illuminate\Support\Str::limit($petition->descripcion, 90) }}</p>
                                    <p class="small fw-bold mt-auto mb-2"><i class="bi bi-pen me-1"></i>{{ $petition->firmantes }} personas han firmado <span class="fw-normal text-gris">de 300.000</span></p>
                                    <a href="{{ route('peticiones.show', $petition->id) }}" class="btn btn-outline-dark btn-sm w-100">Entrar</a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                <p class="text-center text-gris mt-4 d-none" id="sinResultados">No hay peticiones que coincidan con tu búsqueda.</p>
            @else
                <p class="text-gris">Todavía no hay peticiones.</p>
            @endif
        </section>
    </div>
@endsection
