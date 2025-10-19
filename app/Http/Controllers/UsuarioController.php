<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuarios;
use Illuminate\Validation\ValidationException;

class UsuarioController extends Controller
{
    // Crear usuario
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:100',
                'correo' => 'required|email|unique:usuarios,correo',
                'telefono' => 'required|string|max:30',
            ]);

            // Crear usando eloquent
            $usuario = Usuarios::create($validated);

            return response()->json([
                'message' => 'Usuario creado exitosamente',
                'usuario' => $usuario
            ], 201); // 201 Created
        } catch(ValidationException $e) {
            return response()->json([
                'message' => 'Validation data failed',
                'errors' => $e->errors()
            ], 422); // 422 Unprocessable Entity
        } catch(\Exception $e) {
            return response()->json([
                'message' => 'An error failed',
                'error' => $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
    }


    // 5. Encuentra todos los usuarios cuyos nombres comiencen con la letra "R".
    public function searchByName(Request $request)
    {
        $search = $request->query('search', 'R');

        try {
            $users = Usuarios::where('nombre', 'like', $search . '%')->get();

            return response()->json($users);
         } catch(\Exception $e) {
            return response()->json([
                'message' => 'An error failed',
                'error' => $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
    }
}
