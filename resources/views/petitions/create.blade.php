@extends('layouts.public')
@section('content')
    @php $editando = $peticion !== null; @endphp

    <div class="container pt-4 pt-md-5 pb-5">
        <h1 class="titulo-grande mb-2">{{ $editando ? 'Editar petición' : 'Inicia una petición' }}</h1>
        <p class="text-gris mb-4">{{ $editando ? 'Cambia los datos de tu petición.' : 'Cuéntanos qué quieres cambiar. Solo te llevará dos minutos.' }}</p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <form method="POST" enctype="multipart/form-data" action="{{ $editando ? route('peticiones.update', $peticion->id) : route('peticiones.store') }}">
                    @csrf
                    @if ($editando)
                        @method('PUT')
                    @endif

                    <div class="bloque-form mb-3">
                        <h2><span class="num-paso">1</span>Título de la petición</h2>
                        <input type="text" name="titulo" class="form-control mt-3" maxlength="255" required
                               placeholder="Ej.: Más zonas verdes en mi barrio"
                               value="{{ old('titulo', $peticion->titulo ?? request('titulo')) }}">
                    </div>

                    <div class="bloque-form mb-3">
                        <h2><span class="num-paso">2</span>Tema</h2>
                        @php $categoriaElegida = old('categoria_id', $peticion->categoria_id ?? ''); @endphp
                        <select name="categoria_id" id="categoria_id" class="form-select mt-3" required>
                            <option value="" disabled @selected($categoriaElegida === '')>Elige un tema...</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}" @selected((string) $categoriaElegida === (string) $categoria->id)>{{ ucfirst($categoria->nombre) }}</option>
                            @endforeach
                            <option value="otra" @selected($categoriaElegida === 'otra')>Otro tema (escríbelo tú)</option>
                        </select>
                        <input type="text" name="nueva_categoria" id="nueva_categoria" maxlength="100"
                               class="form-control mt-2 {{ $categoriaElegida === 'otra' ? '' : 'd-none' }}"
                               placeholder="Escribe el tema, por ejemplo: Fiestas del pueblo"
                               value="{{ old('nueva_categoria') }}">
                    </div>

                    <div class="bloque-form mb-3">
                        <h2><span class="num-paso">3</span>¿A quién va dirigida?</h2>
                        <input type="text" name="destinatario" class="form-control mt-3" maxlength="255" required
                               placeholder="Ej.: Ayuntamiento de Logroño"
                               value="{{ old('destinatario', $peticion->destinatario ?? '') }}">
                    </div>

                    <div class="bloque-form mb-3">
                        <h2><span class="num-paso">4</span>Explica el problema</h2>
                        <textarea name="descripcion" rows="6" class="form-control mt-3" required
                                  placeholder="Cuenta por qué es importante y qué quieres conseguir.">{{ old('descripcion', $peticion->descripcion ?? '') }}</textarea>
                    </div>

                    <div class="bloque-form mb-4">
                        <h2><span class="num-paso">5</span>Añade hasta dos fotos</h2>
                        <div class="row g-3 mt-1">
                            @foreach (['imagen' => 'Foto 1', 'imagen2' => 'Foto 2'] as $campo => $textoFoto)
                                <div class="col-12 col-md-6">
                                    <label for="{{ $campo }}" class="zona-imagen d-block h-100 mb-0">
                                        <img id="vista-previa-{{ $campo }}" class="img-fluid rounded mb-2 {{ $editando && $peticion->$campo ? '' : 'd-none' }}"
                                             src="{{ $editando && $peticion->$campo ? asset('img/peticiones/'.$peticion->$campo) : '' }}" alt="Vista previa de la {{ strtolower($textoFoto) }}">
                                        <span class="d-block"><i class="bi bi-image fs-3 d-block mb-1"></i><strong>{{ $textoFoto }}</strong></span>
                                        <span class="small text-gris">Pulsa para elegirla · máximo 5 MB{{ $editando ? ' · si no eliges ninguna se mantiene la actual' : '' }}</span>
                                    </label>
                                    <input type="file" name="{{ $campo }}" id="{{ $campo }}" accept="image/*" class="d-none">
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-cj-rojo px-4">{{ $editando ? 'Guardar cambios' : 'Publicar petición' }}</button>
                        <a href="{{ $editando ? route('peticiones.show', $peticion->id) : route('peticiones.index') }}" class="btn btn-outline-dark">Cancelar</a>
                    </div>
                </form>
            </div>

            <aside class="col-12 col-lg-4">
                <div class="consejos">
                    <h2 class="h6 fw-bold mb-3"><i class="bi bi-lightbulb me-1"></i>Consejos</h2>
                    <ul class="small mb-0 ps-3">
                        <li class="mb-2">Elige un título corto y claro.</li>
                        <li class="mb-2">Dirige la petición a quien puede decidir.</li>
                        <li class="mb-2">Cuenta tu historia en primera persona.</li>
                        <li>Las peticiones nuevas quedan pendientes hasta que se aceptan.</li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
    <script>
        const selectTema = document.getElementById('categoria_id');
        const campoOtro = document.getElementById('nueva_categoria');
        selectTema.addEventListener('change', function () {
            const esOtra = this.value === 'otra';
            campoOtro.classList.toggle('d-none', !esOtra);
            campoOtro.required = esOtra;
            if (esOtra) campoOtro.focus();
        });
        campoOtro.required = selectTema.value === 'otra';

        // Vista previa de cada foto al elegirla
        ['imagen', 'imagen2'].forEach(function (campo) {
            document.getElementById(campo).addEventListener('change', function () {
                const vista = document.getElementById('vista-previa-' + campo);
                if (this.files && this.files[0]) {
                    vista.src = URL.createObjectURL(this.files[0]);
                    vista.classList.remove('d-none');
                }
            });
        });
    </script>
@endsection
