<?php
namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;

class InformeController extends Controller
{
    /**
     * Genera un informe detallado para un vehículo, incluyendo su conductor y propietario.
     * * @param string $placa La placa del vehículo a buscar.
     * @return \Illuminate\Http\JsonResponse
     */
    public function informe($placa)
    {
        // Carga el vehículo con sus relaciones (conductor y propietario)
        $vehiculo = Vehiculo::with(['conductor','propietario'])
                            ->where('placa', $placa)
                            ->first();

        if (!$vehiculo) {
            return response()->json([
                'success' => false,
                'message' => 'Vehículo no encontrado'
            ], 404);
        }

        // Se asegura de que las relaciones existan antes de acceder a ellas (aunque por lógica de negocio deberían existir)
        $conductor = $vehiculo->conductor ?? (object)['primer_nombre' => 'N/A', 'segundo_nombre' => '', 'apellidos' => '', 'cedula' => 'N/A', 'telefono' => 'N/A'];
        $propietario = $vehiculo->propietario ?? (object)['primer_nombre' => 'N/A', 'segundo_nombre' => '', 'apellidos' => '', 'cedula' => 'N/A', 'telefono' => 'N/A'];
        
        // Construir el nombre completo de conductor
        $conductor_nombre_completo = trim(
            $conductor->primer_nombre . ' ' .
            $conductor->segundo_nombre . ' ' .
            $conductor->apellidos
        );
        
        // Construir el nombre completo del propietario
        $propietario_nombre_completo = trim(
            $propietario->primer_nombre . ' ' .
            $propietario->segundo_nombre . ' ' .
            $propietario->apellidos
        );

        return response()->json([
            'success' => true,
            'data' => [
                // Datos del Vehículo (se añaden 'color' y 'tipo_vehiculo')
                'placa' => $vehiculo->placa,
                'marca' => $vehiculo->marca,
                'color' => $vehiculo->color,
                'tipo_vehiculo' => $vehiculo->tipo_vehiculo,

                // Datos del Conductor (se añaden 'cedula' y 'telefono', y se corrige el nombre de la clave del nombre)
                'conductor_nombre_completo' => $conductor_nombre_completo,
                'conductor_cedula' => $conductor->cedula,
                'conductor_telefono' => $conductor->telefono,

                // Datos del Propietario (se añaden 'cedula' y 'telefono', y se corrige el nombre de la clave del nombre)
                'propietario_nombre_completo' => $propietario_nombre_completo,
                'propietario_cedula' => $propietario->cedula,
                'propietario_telefono' => $propietario->telefono,
            ]
        ], 200);
    }
}