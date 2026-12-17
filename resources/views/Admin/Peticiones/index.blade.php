@extends('layouts.admin')
@section('content')
    <style>
        .imagen{
            width: 100%;
            height: 100%;
        }
    </style>
    <div class="container">
        <h2 class="py-5 text-center">Peticiones Creadas</h2>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <div class="mb-3">
            <a href="{{ route('admin.peticiones.create') }}" class="btn btn-cj-rojo">Agregar Petición</a>
        </div>

        <div class="">
            @foreach($peticiones as $peticion)
                <div class="card flex-row m-auto mb-2">

                    <div class="w-25">
                        <img class="card-img-left imagen" src="{{ $peticion->imagen ? asset('img/peticiones/'.$peticion->imagen) : asset('img/comunidad.svg') }}" alt="{{ $peticion->titulo }}"/>
                    </div>

                    <div class="card-body my-auto mx-4">
                        <h4 class="card-title h5 h4-sm">{{$peticion->titulo}}</h4>
                        <p class="card-text">{{$peticion->descripcion}}</p>

                        <p class="card-text"><strong>Destinatario:</strong> {{$peticion->destinatario}}</p>
                        <p class="card-text"><strong>Firmantes:</strong> {{$peticion->firmantes}}</p>
                        <p class="card-text"><strong>Estado:</strong>
                            <span class="badge {{ $peticion->estado === 'aceptada' ? 'bg-success' : 'bg-secondary' }}">{{ $peticion->estado }}</span>
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.peticiones.show', $peticion->id) }}" class="btn btn-outline-dark btn-sm">Ver detalle</a>
                        <a href="{{ route('admin.peticiones.edit', $peticion->id) }}" class="btn btn-cj-amarillo btn-sm">Update</a>
                        <form method="post" action="{{ route('admin.peticiones.estado', $peticion->id) }}" class="m-0">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}
                            @if($peticion->estado === 'aceptada')
                                <button type="submit" class="btn btn-secondary btn-sm">Pasar a pendiente</button>
                            @else
                                <button type="submit" class="btn btn-success btn-sm">Aceptar</button>
                            @endif
                        </form>
                        <form method="post" action="{{ route('admin.peticiones.delete', $peticion->id)}}" class="m-0">
                            {{ csrf_field() }}
                            {{ method_field('DELETE') }}
                            <button onclick="return confirm('¿Seguro que quieres borrar esta petición?')" type="submit" class="btn btn-cj-rojo btn-sm">Delete</button>
                        </form>
                        </div>
                    </div>
                </div>

            @endforeach
            {!! $peticiones->links() !!}
        </div>

    </div>

@endsection
