@extends('layouts.admin')
@section('content')
    <div class="container">
        <h2 class="py-5 text-center">Nueva Petición</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.peticiones.store') }}" enctype="multipart/form-data" class="admin-form">
            @csrf

            <div class="mb-3">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" name="titulo" id="titulo" class="form-control" maxlength="255"
                       value="{{ old('titulo') }}" required>
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea name="descripcion" id="descripcion" rows="5" class="form-control" required>{{ old('descripcion') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="destinatario" class="form-label">Destinatario</label>
                <input type="text" name="destinatario" id="destinatario" class="form-control"
                       value="{{ old('destinatario') }}" required>
            </div>

            <div class="mb-3">
                <label for="categoria_id" class="form-label">Categoría</label>
                <select name="categoria_id" id="categoria_id" class="form-select" required>
                    <option value="">Elige una categoría</option>
                    @foreach ($categories as $categoria)
                        <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>
                            {{ $categoria->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="file" class="form-label">Imagen (jpeg, png, jpg, svg)</label>
                <input type="file" name="file" id="file" class="form-control" accept=".jpeg,.jpg,.png,.svg" required>
            </div>

            <div class="mb-3">
                <label for="file2" class="form-label">Segunda imagen (opcional)</label>
                <input type="file" name="file2" id="file2" class="form-control" accept=".jpeg,.jpg,.png,.svg">
            </div>

            <button type="submit" class="btn btn-cj-rojo">Crear Petición</button>
            <a href="{{ route('admin.peticiones.index') }}" class="btn btn-outline-dark">Cancelar</a>
        </form>
    </div>
@endsection
