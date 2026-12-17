@extends('layouts.admin')
@section('content')
    {{-- Misma vista para crear y editar: si la categoría ya existe, es edición --}}
    @php($editando = $categoria->exists)
    <div class="container" style="max-width: 600px;">
        <h2 class="py-5 text-center">{{ $editando ? 'Editar Categoría' : 'Nueva Categoría' }}</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" class="admin-form"
              action="{{ $editando ? route('admin.categorias.update', $categoria->id) : route('admin.categorias.store') }}">
            @csrf
            @if($editando)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control" maxlength="255"
                       value="{{ old('nombre', $categoria->nombre) }}" required>
            </div>

            <button type="submit" class="btn btn-cj-rojo">{{ $editando ? 'Guardar cambios' : 'Crear Categoría' }}</button>
            <a href="{{ route('admin.categorias.index') }}" class="btn btn-outline-dark">Cancelar</a>
        </form>
    </div>
@endsection
