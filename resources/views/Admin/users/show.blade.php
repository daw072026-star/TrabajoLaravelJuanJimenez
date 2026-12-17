@extends('layouts.admin')
@section('content')
    <div class="container">
        <h2 class="py-5 text-center">Detalle del Usuario</h2>

        <div class="card mb-4">
            <div class="card-body p-4">
                <h3 class="card-title">{{ $user->name }}</h3>
                <ul class="list-unstyled mb-4">
                    <li><strong>Id:</strong> {{ $user->id }}</li>
                    <li><strong>Email:</strong> {{ $user->email }}</li>
                    <li><strong>Rol:</strong>
                        @if($user->role == 2)
                            <span class="badge bg-danger">Admin</span>
                        @else
                            <span class="badge bg-secondary">Usuario</span>
                        @endif
                    </li>
                    <li><strong>Peticiones creadas:</strong> {{ $user->peticiones->count() }}</li>
                    <li><strong>Peticiones firmadas:</strong> {{ $user->firmas->count() }}</li>
                    <li><strong>Registrado:</strong> {{ $user->created_at?->format('d/m/Y H:i') }}</li>
                </ul>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-primary">Editar</a>
                    @if($user->firmas->isEmpty() && $user->id != auth()->id())
                        <form method="post" action="{{ route('admin.users.delete', $user->id) }}" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('¿Seguro que quieres borrar este usuario?')" type="submit" class="btn btn-sm btn-danger">Borrar</button>
                        </form>
                    @endif
                    <a href="{{ route('admin.users.index') }}" class="btn btn-link text-dark btn-sm">Volver al listado</a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <h4 class="mb-3">Peticiones creadas</h4>
                <ul class="list-group">
                    @forelse($user->peticiones as $peticion)
                        <li class="list-group-item">
                            <a href="{{ route('admin.peticiones.show', $peticion->id) }}" class="text-dark">{{ $peticion->titulo }}</a>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Ninguna</li>
                    @endforelse
                </ul>
            </div>
            <div class="col-md-6">
                <h4 class="mb-3">Peticiones firmadas</h4>
                <ul class="list-group">
                    @forelse($user->firmas as $peticion)
                        <li class="list-group-item">
                            <a href="{{ route('admin.peticiones.show', $peticion->id) }}" class="text-dark">{{ $peticion->titulo }}</a>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Ninguna</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
