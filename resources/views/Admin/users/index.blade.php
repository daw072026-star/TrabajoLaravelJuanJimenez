@extends('layouts.admin')
@section('content')
    <div class="container">
        <h2 class="py-5 text-center">Usuarios</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->role == 2)
                                <span class="badge bg-danger">Admin</span>
                            @else
                                <span class="badge bg-secondary">Usuario</span>
                            @endif
                        </td>
                        <td class="d-flex gap-2">
                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-outline-dark">Ver</a>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-primary">Editar</a>
                            <form method="post" action="{{ route('admin.users.delete', $user->id) }}">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('¿Seguro que quieres borrar este usuario?')" type="submit" class="btn btn-sm btn-danger">Borrar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No hay usuarios.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {!! $users->links() !!}
    </div>
@endsection
