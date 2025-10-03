<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehiculo; 
use Illuminate\Http\JsonResponse; // Importación necesaria para el type-hinting
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException; // Importación para claridad en la excepción

class VehiculoController extends Controller
{
    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function indexv(): JsonResponse
    {
        // Permite extraer las listas de la base de datos
        $vehiculos = Vehiculo::all();

        if ($vehiculos->isEmpty()) {
            $data = [
                'message' => 'No se encontraron vehículos',
                'status' => 404
            ];
            return response()->json($data, 404); // 404 para "No encontrado"
        }

        return response()->json($vehiculos, 200);
    }

    /**
     * Registra un nuevo vehículo en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storev(Request $request): JsonResponse
    {
        // Validamos la información con los campos del modelo Vehiculo
        $validator = Validator::make($request->all(), [
            
            'placa' => 'required|unique:vehiculos|string|max:10', 
            'color' => 'required|string|max:50',
            'marca' => 'required|string|max:50',
            'tipo_vehiculo' => 'required|string|max:50',
            'conductor_cedula' => 'required|string|max:20', // Asumiendo que es una cédula
            'propietario_cedula' => 'required|string|max:20', // Asumiendo que es una cédula
        ]);

        if ($validator->fails()) {
            $data = [
                'message' => 'Error en la validación de los datos', 
                'errors' => $validator->errors(), 
                'status' => 400
            ];
            return response()->json($data, 400);
        }

        // Crear el nuevo vehículo usando el método create del modelo
        $vehiculo = Vehiculo::create($request->all());

        if (!$vehiculo) {
            $data = ['message' => 'Error al guardar el vehículo', 'status' => 500];
            return response()->json($data, 500);
        }

        $data = ['vehiculo' => $vehiculo, 'status' => 201];
        return response()->json($data, 201);
    }

    /**
     * Muestra la información de un vehículo por su placa.
     *
     * @param  string  $placa
     * @return \Illuminate\Http\JsonResponse
     */
   public function showv($placa): JsonResponse
{
    $vehiculo = Vehiculo::find($placa);

    if (!$vehiculo) {
        $data = ['message' => 'Vehículo no encontrado', 'status' => 404];
        return response()->json($data, 404);
    }

    // CORREGIDO: Cambiar 'vehiculo' por 'vehiculos' para mantener consistencia
    $data = ['vehiculos' => $vehiculo, 'status' => 200];
    return response()->json($data, 200);
}

    /**
     * Elimina un vehículo por su placa.
     *
     * @param  string  $placa
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroyv($placa): JsonResponse
    {
        $vehiculo = Vehiculo::find($placa);

        if (!$vehiculo) {
            $data = ['message' => 'Vehículo no encontrado', 'status' => 404];
            return response()->json($data, 404);
        }

        $vehiculo->delete();
        
        $data = ['mensaje' => 'Vehículo eliminado', 'status' => 200];
        return response()->json($data, 200);
    }

    /**
     * Actualiza completamente (PUT) la información de un vehículo por su placa.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $placa
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatev(Request $request, $placa): JsonResponse
    {
        try {
            $vehiculo = Vehiculo::find($placa);

            if (!$vehiculo) {
                return response()->json(['message' => 'Vehículo no encontrado', 'status' => 404], 404);
            }

            // Validamos todos los campos como requeridos para un PUT completo
            // La placa se valida para ser única, ignorando la del vehículo actual (como en el original)
            $validated = $request->validate([
                'placa' => 'required|string|max:10|unique:vehiculos,placa,' . $placa . ',placa', // CORREGIDO: Ajuste de unique para el PUT
                'color' => 'required|string|max:50',
                'marca' => 'required|string|max:50',
                'tipo_vehiculo' => 'required|string|max:50',
                'conductor_cedula' => 'required|string|max:20',
                'propietario_cedula' => 'required|string|max:20',
            ]);

            // Actualizar el vehículo con los datos validados
            $vehiculo->update($validated);
            
            return response()->json([
                'message' => 'Vehículo Actualizado completamente (PUT)',
                'vehiculo' => $vehiculo,
                'status' => 200
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => 422, // Usamos 422 como en PersonaController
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
     * Actualización parcial (PATCH) de un vehículo por su placa.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $placa
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateparcialv(Request $request, $placa): JsonResponse
    {
        try {
            $vehiculo = Vehiculo::find($placa);

            if (!$vehiculo) {
                return response()->json(['message' => 'Vehículo no encontrado', 'status' => 404], 404);
            }

            // Validación para los campos que pueden venir (opcionales)
            // Usamos 'sometimes|required' para que si el campo viene, se apliquen las reglas
            // excepto para los campos que pueden ser null o para los que no se necesita 'required'
            $validated = $request->validate([
                // Regla 'unique' modificada para ignorar la placa del vehículo actual
                'placa' => 'sometimes|required|string|max:10|unique:vehiculos,placa,' . $placa . ',placa', 
                'color' => 'sometimes|required|string|max:50',
                'marca' => 'sometimes|required|string|max:50',
                'tipo_vehiculo' => 'sometimes|required|string|max:50',
                'conductor_cedula' => 'sometimes|required|string|max:20',
                'propietario_cedula' => 'sometimes|required|string|max:20',
            ]);
            
            // Actualizar el vehículo solo con los campos validados presentes
            // El método update() sobre $vehiculo automáticamente usa solo los campos presentes en $validated
            $vehiculo->update($validated);

            return response()->json([
                'message' => 'Vehículo Actualizado Parcialmente (PATCH)',
                'vehiculo' => $vehiculo,
                'status' => 200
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