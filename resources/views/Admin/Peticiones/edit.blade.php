@extends('layouts.admin')
@section('content')
    <div class="container">
        <h2 class="py-5 text-center">Editar Petición</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.peticiones.update', $peticion->id) }}" enctype="multipart/form-data" class="admin-form">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" name="titulo" id="titulo" class="form-control" maxlength="255"
                       value="{{ old('titulo', $peticion->titulo) }}" required>
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea name="descripcion" id="descripcion" rows="5" class="form-control" required>{{ old('descripcion', $peticion->descripcion) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="destinatario" class="form-label">Destinatario</label>
                <input type="text" name="destinatario" id="destinatario" class="form-control"
                       value="{{ old('destinatario', $peticion->destinatario) }}" required>
            </div>

            <div class="mb-3">
                <label for="categoria_id" class="form-label">Categoría</label>
                <select name="categoria_id" id="categoria_id" class="form-select" required>
                    @foreach ($categories as $categoria)
                        <option value="{{ $categoria->id }}" @selected(old('categoria_id', $peticion->categoria_id) == $categoria->id)>
                            {{ $categoria->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="estado" class="form-label">Estado</label>
                <select name="estado" id="estado" class="form-select" required>
                    <option value="pendiente" @selected(old('estado', $peticion->estado) == 'pendiente')>Pendiente</option>
                    <option value="aceptada" @selected(old('estado', $peticion->estado) == 'aceptada')>Aceptada</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Imagen actual</label>
                <img src="{{ $peticion->imagen ? asset('img/peticiones/'.$peticion->imagen) : asset('img/comunidad.svg') }}"
                     alt="{{ $peticion->titulo }}" style="max-width: 250px;" class="rounded mb-2">
                <label for="file" class="form-label d-block">Cambiar imagen (opcional: jpeg, png, jpg, svg)</label>
                <input type="file" name="file" id="file" class="form-control" accept=".jpeg,.jpg,.png,.svg">
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Segunda imagen actual</label>
                @if($peticion->imagen2)
                    <img src="{{ asset('img/peticiones/'.$peticion->imagen2) }}" alt="{{ $peticion->titulo }}" style="max-width: 250px;" class="rounded mb-2">
                @else
                    <p class="text-muted mb-2">Sin segunda imagen</p>
                @endif
                <label for="file2" class="form-label d-block">Cambiar / añadir segunda imagen (opcional)</label>
                <input type="file" name="file2" id="file2" class="form-control" accept=".jpeg,.jpg,.png,.svg">
            </div>

            <button type="submit" class="btn btn-cj-rojo">Guardar cambios</button>
            <a href="{{ route('admin.peticiones.index') }}" class="btn btn-outline-dark">Cancelar</a>
        </form>
    </div>
@endsection
