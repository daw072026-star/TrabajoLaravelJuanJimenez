<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Peticione;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPeticioneController extends Controller
{
    public function index()
    {
        $peticiones = Peticione::paginate(5);
        return view('admin.peticiones.index', compact('peticiones'));
    }

    public function create()
    {
        $categories = Categoria::all();
        return view('admin.peticiones.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'destinatario' => 'required',
            'categoria_id' => 'required|exists:categoria,id',
            'file' => 'required|file|mimes:jpeg,png,jpg,svg',
            'file2' => 'nullable|file|mimes:jpeg,png,jpg,svg', // segunda imagen (opcional)
        ]);

        $input = $request->all();

        try {
            $categoria = Categoria::findOrFail($input['categoria_id']);
            $user = Auth::user();
            $peticion = new Peticione($input);
            $peticion->categoria()->associate($categoria);
            $peticion->user()->associate($user);

            $peticion->firmantes = 0;
            $peticion->estado = 'pendiente';

            // Guardar la imagen en public/img/peticiones (igual que en PeticioneController)
            $file = $request->file('file');
            $nombre = time().'_'.preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move(public_path('img/peticiones'), $nombre);
            $peticion->imagen = $nombre;

            // Segunda imagen (opcional)
            if ($request->hasFile('file2')) {
                $peticion->imagen2 = $this->subirImagen($request->file('file2'));
            }

            $peticion->save();

            return redirect()->route('admin.peticiones.index')
                ->with('success', 'Petición creada correctamente.');
        } catch (\Exception $e) {
            return back()->withErrors($e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $peticion = Peticione::findOrFail($id);
        $categories = Categoria::all();
        return view('admin.peticiones.edit', compact('peticion', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'destinatario' => 'required',
            'categoria_id' => 'required|exists:categoria,id',
            'estado' => 'required|in:pendiente,aceptada',
            'file' => 'nullable|file|mimes:jpeg,png,jpg,svg', // al editar la imagen es opcional
            'file2' => 'nullable|file|mimes:jpeg,png,jpg,svg', // segunda imagen, también opcional
        ]);

        try {
            $peticion = Peticione::findOrFail($id);
            $peticion->fill($request->only(['titulo', 'descripcion', 'destinatario']));
            $peticion->categoria()->associate(Categoria::findOrFail($request->input('categoria_id')));
            $peticion->estado = $request->input('estado');

            // Solo se cambia la imagen si el admin sube una nueva
            if ($request->hasFile('file')) {
                $anterior = $peticion->imagen ? public_path('img/peticiones/'.$peticion->imagen) : null;
                if ($anterior && is_file($anterior)) {
                    unlink($anterior);
                }

                $file = $request->file('file');
                $nombre = time().'_'.preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
                $file->move(public_path('img/peticiones'), $nombre);
                $peticion->imagen = $nombre;
            }

            // Lo mismo para la segunda imagen
            if ($request->hasFile('file2')) {
                $this->borrarImagen($peticion->imagen2);
                $peticion->imagen2 = $this->subirImagen($request->file('file2'));
            }

            $peticion->save();

            return redirect()->route('admin.peticiones.index')
                ->with('success', 'Petición actualizada correctamente.');
        } catch (\Exception $e) {
            return back()->withErrors($e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $peticion = Peticione::with(['categoria', 'user'])->findOrFail($id);
        return view('admin.peticiones.show', compact('peticion'));
    }

    public function delete($id)
    {
        try {
            $peticion = Peticione::findOrFail($id);

            // Quitar las firmas (tabla peticione_user) antes de borrar la petición
            $peticion->firmantes()->detach();

            // Borrar la imagen de public/img/peticiones
            $ruta = $peticion->imagen ? public_path('img/peticiones/'.$peticion->imagen) : null;
            if ($ruta && is_file($ruta)) {
                unlink($ruta);
            }
            $this->borrarImagen($peticion->imagen2);

            $peticion->delete();

            return redirect()->route('admin.peticiones.index')
                ->with('success', 'Petición eliminada correctamente.');
        } catch (\Exception $e) {
            return back()->withErrors($e->getMessage());
        }
    }

    public function cambiarEstado($id)
    {
        $peticion = Peticione::findOrFail($id);
        $peticion->estado = $peticion->estado === 'aceptada' ? 'pendiente' : 'aceptada';
        $peticion->save();

        return back()->with('success', 'Estado cambiado a "'.$peticion->estado.'".');
    }

    // Guarda una imagen en public/img/peticiones y devuelve su nombre
    private function subirImagen($file): string
    {
        $nombre = time().'_'.preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
        $file->move(public_path('img/peticiones'), $nombre);
        return $nombre;
    }

    // Borra una imagen de public/img/peticiones si existe
    private function borrarImagen(?string $nombre): void
    {
        $ruta = $nombre ? public_path('img/peticiones/'.$nombre) : null;
        if ($ruta && is_file($ruta)) {
            unlink($ruta);
        }
    }
}
