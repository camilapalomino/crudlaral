<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Usuario;

class UsuarioController extends Controller
{

public function index()
{
    try {
        $usuarios = Usuario::all();

        return response()->json([
            'success' => true,
            'message' => 'Usuarios obtenidos correctamente',
            'data' => $usuarios,
            'count' => $usuarios->count()
        ], 200);
        
    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => 'Error al obtener usuarios',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function show($id)
{
    try {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Usuario encontrado',
            'data' => $usuario
        ], 200);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => 'Error al buscar usuario',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function store(Request $request)
{
    try {
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios,email',
            'edad' => 'nullable|integer|min:1|max:120'
        ]);

        $usuario = Usuario::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Usuario creado exitosamente',
            'data' => $usuario
        ], 201);

    } catch (\Illuminate\Validation\ValidationException $e) {

        return response()->json([
            'success' => false,
            'message' => 'Error de validación',
            'errors' => $e->errors()
        ], 422);
    }
}

public function update(Request $request, $id)
{
    try {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado'
            ], 404);
        }

        $validatedData = $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios,email,' . $id,
            'edad' => 'nullable|integer|min:1|max:120'
        ]);

        $usuario->update($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Usuario actualizado exitosamente',
            'data' => $usuario
        ], 200);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => 'Error al actualizar usuario',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function destroy($id)
{
    try {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado'
            ], 404);
        }

        $usuario->delete();

        return response()->json([
            'success' => true,
            'message' => 'Usuario eliminado exitosamente'
        ], 200);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => 'Error al eliminar usuario',
            'error' => $e->getMessage()
        ], 500);
    }
}



public function buscar($nombre)
{
    try {
        $usuarios = Usuario::where('nombre', 'LIKE', "%$nombre%")->get();

        if ($usuarios->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontraron usuarios'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Resultados de la búsqueda',
            'data' => $usuarios,
            'count' => $usuarios->count()
        ], 200);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => 'Error en la búsqueda',
            'error' => $e->getMessage()
        ], 500);
    }
    }
}
