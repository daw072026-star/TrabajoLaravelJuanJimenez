@extends('layouts.admin')
@section('content')
    <div class="container">
        <h2 class="py-5 text-center">Categorías Creadas</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- Agregar categoría --}}
        <div class="mb-3">
            <a href="{{ route('admin.categorias.create') }}" class="btn btn-cj-rojo">Agregar Categoría</a>
        </div>

        @foreach($categorias as $categoria)
            <div class="card flex-row align-items-center m-auto mb-2">
                <div class="card-body my-auto mx-4">
                    <h4 class="card-title h5 mb-1">{{ $categoria->nombre }}</h4>
                    <p class="card-text text-muted mb-0">Peticiones asociadas: {{ $categoria->peticiones_count }}</p>
                </div>

                {{-- Botones de Ver, Editar y Eliminar --}}
                <div class="d-flex flex-wrap gap-2 me-4">
                    <a href="{{ route('admin.categorias.show', $categoria->id) }}" class="btn btn-outline-dark btn-sm">Ver</a>
                    <a href="{{ route('admin.categorias.edit', $categoria->id) }}" class="btn btn-cj-amarillo btn-sm">Editar</a>
                    <form action="{{ route('admin.categorias.delete', $categoria->id) }}" method="post" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('¿Seguro que quieres borrar esta categoría?')" type="submit" class="btn btn-cj-rojo btn-sm"
                                @if($categoria->peticiones_count > 0) disabled title="Tiene peticiones asociadas" @endif>Eliminar</button>
                    </form>
                </div>
            </div>
        @endforeach

        {!! $categorias->links() !!}
    </div>
@endsection
