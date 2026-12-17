<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class AdminCategoriaController extends Controller
{
    // Listado de categorías (con cuántas peticiones tiene cada una)
    public function index()
    {
        $categorias = Categoria::withCount('peticiones')->paginate(5);
        return view('admin.categorias.index', compact('categorias'));
    }

    // Detalle de una categoría y sus peticiones
    public function show($id)
    {
        $categoria = Categoria::with('peticiones')->findOrFail($id);
        return view('admin.categorias.show', compact('categoria'));
    }

    // Formulario para crear (usa la misma vista que editar)
    public function create()
    {
        $categoria = new Categoria();
        return view('admin.categorias.edit-add', compact('categoria'));
    }

    // Guardar la nueva categoría
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:categoria,nombre',
        ]);

        Categoria::create($request->only('nombre'));

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría creada correctamente.');
    }

    // Formulario para editar
    public function edit($id)
    {
        $categoria = Categoria::findOrFail($id);
        return view('admin.categorias.edit-add', compact('categoria'));
    }

    // Guardar los cambios
    public function update(Request $request, $id)
    {
        $categoria = Categoria::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255|unique:categoria,nombre,' . $categoria->id,
        ]);

        $categoria->update($request->only('nombre'));

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría actualizada correctamente.');
    }

    // Borrar: solo si no tiene peticiones asociadas
    public function delete($id)
    {
        $categoria = Categoria::withCount('peticiones')->findOrFail($id);

        if ($categoria->peticiones_count > 0) {
            return redirect()->route('admin.categorias.index')
                ->with('error', 'No se puede borrar la categoría "' . $categoria->nombre . '" porque tiene peticiones asociadas.');
        }

        $categoria->delete();

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría eliminada correctamente.');
    }
}
