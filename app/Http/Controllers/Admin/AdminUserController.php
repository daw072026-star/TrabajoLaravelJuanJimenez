<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    // Listado de usuarios
    public function index()
    {
        $users = User::paginate(5);
        return view('admin.users.index', compact('users'));
    }

    // Detalle de un usuario: sus peticiones creadas y las que ha firmado
    public function show($id)
    {
        $user = User::with(['peticiones', 'firmas'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    // Formulario para editar un usuario
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    // Guardar los cambios del usuario
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'role'  => 'required|in:1,2',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role; // 1 = usuario, 2 = admin
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Usuario actualizado');
    }

    // Borrar un usuario
    public function delete($id)
    {
        $user = User::findOrFail($id);

        // Para no borrarte a ti mismo
        if ($user->id == Auth::id()) {
            return redirect()->route('admin.users.index')->with('error', 'No puedes borrar tu propio usuario');
        }

        // Si ha firmado peticiones no se puede borrar (integridad referencial con peticione_user)
        if ($user->firmas()->exists()) {
            return redirect()->route('admin.users.index')->with('error', 'No se puede borrar a "' . $user->name . '" porque ha firmado peticiones.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Usuario borrado');
    }
}
