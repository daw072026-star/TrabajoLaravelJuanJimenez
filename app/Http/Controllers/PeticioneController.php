<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Peticione;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class PeticioneController extends Controller implements HasMiddleware
{
    // Solo el listado y el detalle son públicos; lo demás pide iniciar sesión
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['index', 'show']),
        ];
    }

    public function index()
    {
        $peticiones = Peticione::with('categoria')->orderBy('created_at', 'desc')->get();
        $titulo = 'Descubrir peticiones';
        $subtitulo = 'Explora las peticiones y encuentra las que te interesan.';

        return view('petitions.index', compact('peticiones', 'titulo', 'subtitulo'));
    }

    public function listMine()
    {
        $peticiones = Peticione::with('categoria')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        $titulo = 'Mis peticiones';
        $subtitulo = 'Las peticiones que has iniciado tú.';

        return view('petitions.index', compact('peticiones', 'titulo', 'subtitulo'));
    }

    public function peticionesFirmadas()
    {
        $peticiones = Auth::user()->firmas()->with('categoria')->get();
        $titulo = 'Peticiones firmadas';
        $subtitulo = 'Las peticiones que has apoyado con tu firma.';

        return view('petitions.index', compact('peticiones', 'titulo', 'subtitulo'));
    }

    public function show($id)
    {
        $peticion = Peticione::with(['categoria', 'user', 'firmantes'])->findOrFail($id);
        $yaFirmada = Auth::check() && $peticion->getRelation('firmantes')->contains('id', Auth::id());

        return view('petitions.show', compact('peticion', 'yaFirmada'));
    }

    public function create(Request $request)
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $peticion = null;

        return view('petitions.create', compact('categorias', 'peticion'));
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);

        $peticion = new Peticione($datos);
        $peticion->firmantes = 0;
        $peticion->estado = 'pendiente';
        $peticion->user()->associate(Auth::user());
        $peticion->categoria()->associate($this->categoriaElegida($request));
        $peticion->imagen = $this->guardarImagen($request, 'imagen');
        $peticion->imagen2 = $this->guardarImagen($request, 'imagen2');
        $peticion->save();

        return redirect()->route('peticiones.show', $peticion->id)
            ->with('success', 'Petición creada. Quedará pendiente hasta que se acepte.');
    }

    public function edit($id)
    {
        $peticion = $this->peticionPropia($id);
        $categorias = Categoria::orderBy('nombre')->get();

        return view('petitions.edit', compact('categorias', 'peticion'));
    }

    public function update(Request $request, $id)
    {
        $peticion = Peticione::findOrFail($id);

        try {
            $this->authorize('update', $peticion); // incluir authorize
        } catch (AuthorizationException $exception) {
            return back()->with('error', 'No tienes permiso para modificar esta petición.')->withInput();
        }

        $datos = $this->validar($request);

        $peticion->fill($datos);
        $peticion->categoria()->associate($this->categoriaElegida($request));
        // Solo se cambia la foto que el usuario haya vuelto a elegir
        foreach (['imagen', 'imagen2'] as $campo) {
            if ($request->hasFile($campo)) {
                $this->borrarImagen($peticion->$campo);
                $peticion->$campo = $this->guardarImagen($request, $campo);
            }
        }
        $peticion->save();

        return redirect()->route('peticiones.show', $peticion->id)->with('success', 'Petición actualizada.');
    }

    public function delete($id)
    {
        $peticion = $this->peticionPropia($id);

        if ($peticion->firmantes > 0) {
            return back()->with('error', 'No se puede eliminar una petición que ya tiene firmas.');
        }

        $this->borrarImagen($peticion->imagen);
        $this->borrarImagen($peticion->imagen2);
        $peticion->delete();

        return redirect()->route('peticiones.mine')->with('success', 'Petición eliminada.');
    }

    public function firmar($id)
    {
        $peticion = Peticione::findOrFail($id);

        if ($peticion->firmantes()->where('user_id', Auth::id())->exists()) {
            return back()->with('error', 'Ya has firmado esta petición.');
        }

        $peticion->firmantes()->attach(Auth::id());
        $peticion->firmantes = $peticion->firmantes + 1;
        $peticion->save();

        return back()->with('success', '¡Gracias por firmar la petición!');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'destinatario' => 'required|string|max:255',
            'categoria_id' => ['required', function ($campo, $valor, $fallo) {
                if ($valor !== 'otra' && ! Categoria::whereKey($valor)->exists()) {
                    $fallo('El tema elegido no existe.');
                }
            }],
            'nueva_categoria' => 'required_if:categoria_id,otra|nullable|string|max:100',
            'imagen' => 'nullable|image|max:5120',
            'imagen2' => 'nullable|image|max:5120',
        ], [
            'titulo.required' => 'El título es obligatorio.',
            'descripcion.required' => 'Explica de qué trata la petición.',
            'destinatario.required' => 'Indica a quién va dirigida la petición.',
            'categoria_id.required' => 'Elige un tema.',
            'nueva_categoria.required_if' => 'Escribe el tema de tu petición.',
            'imagen.image' => 'El archivo tiene que ser una imagen (jpg, png, gif, webp...).',
            'imagen.max' => 'La foto no puede pesar más de 5 MB.',
            'imagen.uploaded' => 'No se ha podido subir la foto. Prueba con una de menos de 2 MB.',
            'imagen2.image' => 'La segunda foto tiene que ser una imagen (jpg, png, gif, webp...).',
            'imagen2.max' => 'La segunda foto no puede pesar más de 5 MB.',
            'imagen2.uploaded' => 'No se ha podido subir la segunda foto. Prueba con una de menos de 2 MB.',
        ]);
    }

    // Devuelve el tema elegido o crea uno nuevo si el usuario ha escrito otro
    private function categoriaElegida(Request $request): Categoria
    {
        if ($request->input('categoria_id') !== 'otra') {
            return Categoria::findOrFail($request->input('categoria_id'));
        }

        $nombre = trim($request->input('nueva_categoria'));
        $existente = Categoria::whereRaw('LOWER(nombre) = ?', [mb_strtolower($nombre)])->first();

        return $existente ?? Categoria::create(['nombre' => ucfirst($nombre)]);
    }

    // Guarda la foto del campo indicado (imagen o imagen2) en public/img/peticiones y devuelve su nombre
    private function guardarImagen(Request $request, string $campo = 'imagen'): ?string
    {
        if (! $request->hasFile($campo)) {
            return null;
        }

        $foto = $request->file($campo);
        $nombre = time().'_'.$campo.'_'.preg_replace('/[^A-Za-z0-9._-]/', '_', $foto->getClientOriginalName());
        $foto->move(public_path('img/peticiones'), $nombre);

        return $nombre;
    }

    private function borrarImagen(?string $nombre): void
    {
        if ($nombre && is_file(public_path('img/peticiones/'.$nombre))) {
            unlink(public_path('img/peticiones/'.$nombre));
        }
    }

    // Busca una petición y comprueba que es del usuario conectado
    private function peticionPropia($id): Peticione
    {
        $peticion = Peticione::findOrFail($id);
        abort_if((int) $peticion->user_id !== (int) Auth::id(), 403, 'Solo puedes modificar tus propias peticiones.');

        return $peticion;
    }
}
