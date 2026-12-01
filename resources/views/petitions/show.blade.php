@extends('layouts.public')
@section('content')
    @php
        $objetivo = 300000;
        $porcentaje = min(100, $peticion->firmantes / $objetivo * 100);
        $listaFirmantes = $peticion->getRelation('firmantes');
    @endphp

    <div class="container pt-4 pb-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-3">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('peticiones.index') }}">Peticiones</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $peticion->categoria?->nombre ?? 'Sin categoría' }}</li>
            </ol>
        </nav>

        <h1 class="titulo-peticion mb-4">{{ $peticion->titulo }}</h1>

        <div class="row g-4 g-lg-5">
            <div class="col-12 col-lg-8">
                @if ($peticion->imagen2)
                    {{-- Dos fotos: una al lado de la otra --}}
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <img src="{{ $peticion->imagen ? asset('img/peticiones/'.$peticion->imagen) : asset('img/carril-bici.svg') }}" class="img-peticion" alt="{{ $peticion->titulo }}">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/peticiones/'.$peticion->imagen2) }}" class="img-peticion" alt="{{ $peticion->titulo }} (foto 2)">
                        </div>
                    </div>
                @else
                    <img src="{{ $peticion->imagen ? asset('img/peticiones/'.$peticion->imagen) : asset('img/carril-bici.svg') }}" class="img-peticion mb-3" alt="{{ $peticion->titulo }}">
                @endif

                <div class="d-flex flex-wrap gap-3 small mb-4">
                    <span class="d-flex align-items-center gap-2">
                        <img src="{{ asset('img/persona-1.svg') }}" class="avatar-mini" alt="">
                        <span>Iniciada por <strong>{{ $peticion->user?->name ?? 'Usuario desconocido' }}</strong></span>
                    </span>
                    @if ($peticion->created_at)
                        <span class="d-flex align-items-center gap-1 text-gris"><i class="bi bi-calendar3"></i> {{ $peticion->created_at->format('d/m/Y') }}</span>
                    @endif
                    <span class="d-flex align-items-center gap-1 text-gris"><i class="bi bi-tag"></i> {{ $peticion->categoria?->nombre ?? 'Sin categoría' }}</span>
                    @if ($peticion->estado === 'aceptada')
                        <span class="d-flex align-items-center gap-1 etiqueta-verificada"><i class="bi bi-trophy-fill"></i> Aceptada</span>
                    @else
                        <span class="d-flex align-items-center gap-1 text-gris"><span class="punto-rojo"></span> Pendiente</span>
                    @endif
                </div>

                <section class="historia">
                    <h2 class="h4 mb-3">Descripción</h2>
                    <p style="white-space: pre-line">{{ $peticion->descripcion }}</p>
                </section>

                <section class="mt-5">
                    <h2 class="h5 mb-3">Dirigida a</h2>
                    <div class="list-group">
                        <div class="list-group-item d-flex align-items-center gap-3 py-3">
                            <span class="rounded-circle bg-suave d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:2.5rem;height:2.5rem"><i class="bi bi-bank"></i></span>
                            <div><strong class="d-block">{{ $peticion->destinatario }}</strong><span class="small text-gris">Quien puede tomar la decisión</span></div>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="col-12 col-lg-4">
                <div class="columna-firma">
                    <div class="caja-firma">
                        <p class="mb-1"><span class="contador-firmas">{{ $peticion->firmantes }}</span> <span class="etiqueta-verificada"><i class="bi bi-patch-check-fill"></i> personas han firmado</span></p>
                        <div class="progress mb-2" role="progressbar" aria-label="Progreso de firmas" aria-valuenow="{{ round($porcentaje) }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: {{ $porcentaje }}%"></div>
                        </div>
                        <p class="small mb-3">Objetivo: <strong>300.000 firmas</strong></p>

                        @auth
                            @if ($yaFirmada ?? false)
                                <button class="btn btn-outline-dark w-100 mb-3" disabled><i class="bi bi-check2-circle me-1"></i>Ya has firmado</button>
                            @else
                                <form method="POST" action="{{ route('peticiones.firmar', $peticion->id) }}" class="mb-3">
                                    @csrf
                                    <button type="submit" class="btn btn-cj-rojo w-100 py-2"><i class="bi bi-pen me-1"></i>Firma esta petición</button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-cj-rojo w-100 py-2 mb-2"><i class="bi bi-pen me-1"></i>Firma esta petición</a>
                            <p class="small text-gris text-center mb-3">Necesitas <a href="{{ route('login') }}">iniciar sesión</a> para firmar.</p>
                        @endauth

                        <h2 class="h6 fw-bold mb-2">Últimos firmantes</h2>
                        @forelse ($listaFirmantes->take(5) as $firmante)
                            <div class="d-flex align-items-center gap-2 firma-reciente bg-suave rounded p-2 mb-2">
                                <img src="{{ asset('img/persona-'.(($loop->index % 5) + 1).'.svg') }}" class="avatar-mini" alt="">
                                <strong>{{ $firmante->name }}</strong>
                            </div>
                        @empty
                            <p class="small text-gris mb-0">Todavía nadie ha firmado.</p>
                        @endforelse
                    </div>

                    @auth
                        @if ((int) $peticion->user_id === (int) Auth::id())
                            <div class="d-flex gap-2 mt-3">
                                <a href="{{ route('peticiones.edit', $peticion->id) }}" class="btn btn-outline-dark w-50">Editar</a>
                                <form method="POST" action="{{ route('peticiones.delete', $peticion->id) }}" class="w-50" onsubmit="return confirm('¿Seguro que quieres eliminar esta petición?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger w-100">Eliminar</button>
                                </form>
                            </div>
                        @endif
                    @endauth
                    <a href="{{ route('peticiones.create') }}" class="btn btn-outline-dark w-100 mt-3">Inicia tu propia petición</a>
                </div>
            </aside>
        </div>
    </div>
@endsection
