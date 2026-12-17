@extends('layouts.admin')
@section('content')
    <div class="container">
        <h2 class="py-5 text-center">Detalle de la Categoría</h2>

        <div class="card mb-4">
            <div class="card-body p-4">
                <h3 class="card-title">{{ $categoria->nombre }}</h3>
                <ul class="list-unstyled mb-4">
                    <li><strong>Id:</strong> {{ $categoria->id }}</li>
                    <li><strong>Peticiones asociadas:</strong> {{ $categoria->peticiones->count() }}</li>
                    <li><strong>Creada:</strong> {{ $categoria->created_at?->format('d/m/Y H:i') }}</li>
                </ul>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.categorias.edit', $categoria->id) }}" class="btn btn-cj-amarillo btn-sm">Editar</a>
                    @if($categoria->peticiones->isEmpty())
                        <form method="post" action="{{ route('admin.categorias.delete', $categoria->id) }}" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('¿Seguro que quieres borrar esta categoría?')" type="submit" class="btn btn-cj-rojo btn-sm">Eliminar</button>
                        </form>
                    @endif
                    <a href="{{ route('admin.categorias.index') }}" class="btn btn-link text-dark btn-sm">Volver al listado</a>
                </div>
            </div>
        </div>

        @if($categoria->peticiones->isNotEmpty())
            <h4 class="mb-3">Peticiones de esta categoría</h4>
            <ul class="list-group">
                @foreach($categoria->peticiones as $peticion)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.peticiones.show', $peticion->id) }}" class="text-dark">{{ $peticion->titulo }}</a>
                        <span class="badge {{ $peticion->estado === 'aceptada' ? 'bg-success' : 'bg-secondary' }}">{{ $peticion->estado }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
