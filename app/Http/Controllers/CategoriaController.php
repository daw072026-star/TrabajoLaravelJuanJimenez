<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index(){
        $categorias = Categoria::all();
        return response()->json($categorias);
    }

    public function store(Request $request){
        $nombre = $this->validateNombre();
        if($nombre->fails()){
            return response()->json($nombre->messages(), 422);
        }
        $categoria = Categoria::create($nombre->validated());
        return response()->json(['message' => 'Categoria creada', 'data' => $categoria],201);
    }

    public function show($id){
        $categoria = Categoria::findOrFail($id);
        return response()->json($categoria, 200);
    }

    public function validateNombre(){
        return Validator::make(request()->all(),[
            'nombre' => 'required|string|max:25'
        ]);
    }
    public function listPeticiones($id){
        $categoria = Categoria::findOrFail($id);
        $peticiones = $categoria->peticiones()->get();
        $total = $peticiones->count();
        return response()->json(['message' => 'Peticiones encontradas','total' => $total,'data' => $peticiones], 200);
    }
}
