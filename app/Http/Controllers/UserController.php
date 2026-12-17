<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index(){
        return response()->json(['message' => 'Users', 'data' => User::all()], 200);
    }
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'c_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->messages(), 400);
        }
        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);
        return response()->json(['message' => 'User Created', 'data' => $user], 200);
    }

    public function show(User $user)
    {
        return response()->json(['message' => '', 'data' => $user], 200);
    }
    public function listPeticiones($id){
        $user = User::findOrFail($id);
        $peticiones=$user->peticiones()->get();
        return response()->json(['message' => 'Peticiones encontradas', 'data' =>$peticiones], 201);
    }
    // Peticiones que ha firmado el usuario conectado (ruta /users/firmas)
    public function peticionesFirmadas(Request $request)
    {
        $peticiones = $request->user()->firmas()->with('categoria')->get();
        return response()->json(['message' => 'Peticiones firmadas', 'data' => $peticiones], 200);
    }
}
