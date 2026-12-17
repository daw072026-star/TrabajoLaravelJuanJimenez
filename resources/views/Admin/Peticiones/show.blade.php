@extends('layouts.admin')
@section('content')
    <div class="container">
        <h2 class="py-5 text-center">Detalle de la Petición</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="card">
            <div class="row g-0">
                <div class="col-md-5">
                    <img class="imagen w-100 h-100" style="max-height: 420px;"
                         src="{{ $peticion->imagen ? asset('img/peticiones/'.$peticion->imagen) : asset('img/comunidad.svg') }}"
                         alt="{{ $peticion->titulo }}">
                    @if($peticion->imagen2)
                        <img class="imagen w-100 mt-2" style="max-height: 300px; object-fit: cover;"
                             src="{{ asset('img/peticiones/'.$peticion->imagen2) }}" alt="{{ $peticion->titulo }} (2)">
                    @endif
                </div>
                <div class="col-md-7">
                    <div class="card-body p-4">
                        <h3 class="card-title">{{ $peticion->titulo }}</h3>
                        <p class="card-text">{{ $peticion->descripcion }}</p>

                        <ul class="list-unstyled mb-4">
                            <li><strong>Destinatario:</strong> {{ $peticion->destinatario }}</li>
                            <li><strong>Categoría:</strong> {{ $peticion->categoria->nombre ?? 'Sin categoría' }}</li>
                            <li><strong>Creada por:</strong> {{ $peticion->user->name ?? 'Usuario eliminado' }}</li>
                            <li><strong>Firmantes:</strong> {{ $peticion->firmantes }}</li>
                            <li>
                                <strong>Estado:</strong>
                                <span class="badge {{ $peticion->estado === 'aceptada' ? 'text-bg-success' : 'text-bg-warning' }}">
                                    {{ $peticion->estado }}
                                </span>
                            </li>
                            <li><strong>Fecha:</strong> {{ $peticion->created_at?->format('d/m/Y H:i') }}</li>
                        </ul>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.peticiones.edit', $peticion->id) }}" class="btn btn-cj-amarillo btn-sm">Update</a>

                            <form method="post" action="{{ route('admin.peticiones.estado', $peticion->id) }}" class="m-0">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-outline-dark btn-sm">
                                    {{ $peticion->estado === 'aceptada' ? 'Marcar como pendiente' : 'Aceptar petición' }}
                                </button>
                            </form>

                            <form method="post" action="{{ route('admin.peticiones.delete', $peticion->id) }}" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('¿Seguro que quieres borrar esta petición?')" type="submit" class="btn btn-cj-rojo btn-sm">Delete</button>
                            </form>

                            <a href="{{ route('admin.peticiones.index') }}" class="btn btn-link text-dark btn-sm">Volver al listado</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
