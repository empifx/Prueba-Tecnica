<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse; // <-- CORREGIDO: Importación necesaria para el type-hinting
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException; // <-- Importación para claridad en la excepción

class PersonaController extends Controller
{
    /**
     * Lista todas las personas registradas.
     * * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        $persona = Persona::all(); // Permite extraer las listas de la base de datos
        
        if ($persona->isEmpty()) {
            $data = [
                'message' => 'No se encontraron personas',
                'status' => 404
            ];
            // CORREGIDO: Usamos 404 para "Not Found" en lugar de 400.
            return response()->json($data, 404);
        }
        return response()->json($persona, 200);
    }
    
    /**
     * Registra una nueva persona en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // Permite validar la informacion
        $validator = Validator::make($request->all(), [
            'cedula' => 'required|unique:personas|string|max:20', // CORREGIDO: Añadido unique para cédula y tipo/largo
            'primer_nombre' => 'required|string|max:50',
            'segundo_nombre' => 'nullable|string|max:50', // Segundo nombre opcional
            'apellidos' => 'required|string|max:100',
            'direccion' => 'required|string|max:200',
            'telefono' => 'required|string|max:15',
            'ciudad' => 'required|string|max:50',
        ]);
        
        if ($validator->fails()) {
            $data = [
                'message' => 'Error en la validación de los datos', 
                'errors' => $validator->errors(), 
                'status' => 400
            ];
            return response()->json($data, 400);
        }
        
        $persona = Persona::create($request->all());
        
        if (!$persona) {
            $data = ['message' => 'Error en la creación del registro', 'status' => 500];
            return response()->json($data, 500);
        }
        
        $data = ['persona' => $persona, 'status' => 201];
        return response()->json($data, 201);
    }

    /**
     * Muestra la información de una persona por su cédula.
     *
     * @param  string  $cedula
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($cedula): JsonResponse
    {
        // Usamos where()->first() ya que cédula no es la clave primaria por defecto
        $persona = Persona::where('cedula', $cedula)->first(); 
        
        if (!$persona) {
            $data = ['message' => 'Persona no encontrada', 'status' => 404];
            return response()->json($data, 404);
        }
        
        $data = ['persona' => $persona, 'status' => 200];
        return response()->json($data, 200);
    }

    /**
     * Elimina una persona por su cédula.
     *
     * @param  string  $cedula
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($cedula): JsonResponse
    {
        $persona = Persona::where('cedula', $cedula)->first();
        
        if (!$persona) {
            $data = ['message' => 'Persona no encontrada', 'status' => 404];
            return response()->json($data, 404);
        }
        
        $persona->delete();
        $data = ['mensaje' => 'Usuario eliminado', 'status' => 200];
        return response()->json($data, 200);
    }

    /**
     * Actualiza completamente (PUT) la información de una persona por su cédula.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $cedula
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $cedula): JsonResponse // Importación de JsonResponse corregida
    {
        try {
            // Buscar la persona por cédula
            $persona = Persona::where('cedula', $cedula)->first();
            
            if (!$persona) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Persona no encontrada'
                ], 404);
            }

            // Validar los datos - Todos los campos son obligatorios para un PUT completo
            $validated = $request->validate([
                'primer_nombre' => 'required|string|max:50',
                'segundo_nombre' => 'nullable|string|max:50',
                'apellidos' => 'required|string|max:100',
                'direccion' => 'required|string|max:200',
                'telefono' => 'required|string|max:15',
                'ciudad' => 'required|string|max:50'
                // La cédula no se actualiza ya que es el identificador de la búsqueda
            ]);

            // Actualizar la persona
            $persona->update($validated);

            return response()->json([
                'status' => 200,
                'message' => 'Usuario Actualizado completamente (PUT)',
                'persona' => $persona
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => 422,
                'message' => 'Error en la validación de los datos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error interno del servidor: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Actualiza parcialmente (PATCH) la información de una persona por su cédula.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $cedula
     * @return \Illuminate\Http\JsonResponse
     */
    public function partialUpdate(Request $request, $cedula): JsonResponse
    {
        try {
            // Buscar la persona por cédula
            $persona = Persona::where('cedula', $cedula)->first();
            
            if (!$persona) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Persona no encontrada'
                ], 404);
            }

            // Validar los datos - Usamos 'sometimes|required' para asegurar que si el campo viene, tenga el formato correcto.
            $validated = $request->validate([
                // Nota: Usamos 'sometimes' para hacer los campos opcionales en un PATCH
                'primer_nombre' => 'sometimes|required|string|max:50',
                'segundo_nombre' => 'nullable|string|max:50', // nullable no necesita 'sometimes' si siempre puede ser null
                'apellidos' => 'sometimes|required|string|max:100',
                'direccion' => 'sometimes|required|string|max:200',
                'telefono' => 'sometimes|required|string|max:15',
                'ciudad' => 'sometimes|required|string|max:50'
            ]);

            // Actualizar la persona solo con los campos validados presentes
            $persona->update($validated);

            return response()->json([
                'status' => 200,
                'message' => 'Usuario Actualizado parcialmente (PATCH)',
                'persona' => $persona
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => 422,
                'message' => 'Error en la validación de los datos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error interno del servidor: ' . $e->getMessage()
            ], 500);
        }
    }
}
