<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intrared - Listado de Vehículos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .table-container {
            max-height: 70vh; 
            overflow-y: auto;
            border-radius: 0.75rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        th {
            position: sticky;
            top: 0;
            background-color: #2563EB; 
            color: white;
            padding: 0.75rem 1.5rem;
            text-align: left;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            z-index: 10;
        }

        td {
            padding: 0.75rem 1.5rem;
            border-bottom: 1px solid #E5E7EB; 
            white-space: nowrap; 
            max-width: 150px; 
            overflow: hidden;
            text-overflow: ellipsis;
        }

        tr:nth-child(even) {
            background-color: #F9FAFB; 
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col items-center p-4 md:p-8">

    <script>
        const API_BASE_URL = 'http://localhost:8000/api/'; 
    </script>

    <div class="w-full max-w-7xl bg-white p-6 md:p-10 rounded-3xl shadow-2xl">

        <h1 class="text-3xl md:text-4xl font-extrabold text-blue-700 text-center mb-2">
            Listado Completo de Vehículos
        </h1>
        <p class="text-center text-gray-600 mb-8 text-lg">
            Tabla con todos los vehículos registrados y sus datos principales.
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-4 mb-8">
            <button onclick="navigate('/informe')"
                class="bg-gray-200 text-gray-700 hover:bg-blue-600 hover:text-white px-4 py-2 rounded-lg text-sm font-semibold transition duration-150">
                &larr; Volver a Consultas
            </button>
             <button onclick="fetchVehicleList(true)"
                class="bg-blue-600 text-white hover:bg-blue-700 px-4 py-2 rounded-lg text-sm font-semibold transition duration-150">
                Recargar Datos
            </button>
        </div>
        
        <div id="statusMessage" class="hidden text-center p-3 rounded-lg font-medium mb-6 transition duration-300"></div>

        <div id="tableWrapper" class="table-container bg-white hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-blue-600">
                    <tr>
                        <th>Placa</th>
                        <th>Marca</th>
                        <th>Color</th>
                        <th>Tipo Vehículo</th>
                        <th>Conductor</th>
                        <th>Propietario</th>
                    </tr>
                </thead>
                <tbody id="vehicleTableBody" class="bg-white divide-y divide-gray-200 text-sm">
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const statusMessage = document.getElementById('statusMessage');
        const tableWrapper = document.getElementById('tableWrapper');
        const vehicleTableBody = document.getElementById('vehicleTableBody');
        
        function showStatusMessage(message, type) {
            statusMessage.textContent = message;
            statusMessage.className = 'p-3 rounded-lg font-medium mb-6';
            
            switch (type) {
                case 'success':
                    statusMessage.classList.add('bg-green-100', 'text-green-800');
                    break;
                case 'error':
                    statusMessage.classList.add('bg-red-100', 'text-red-800');
                    break;
                case 'loading':
                    statusMessage.classList.add('bg-yellow-100', 'text-yellow-800');
                    break;
                case 'info':
                    statusMessage.classList.add('bg-blue-100', 'text-blue-800');
                    break;
            }
            statusMessage.classList.remove('hidden');
        }

        function hideStatusMessage() {
            statusMessage.classList.add('hidden');
        }

        function navigate(url) {
            window.location.href = url;
        }

        function clearTable() {
            vehicleTableBody.innerHTML = '';
            tableWrapper.classList.add('hidden');
        }

        function renderVehicleList(data) {
            clearTable();
            
            if (!data || data.length === 0) {
                showStatusMessage('No se encontraron vehículos registrados.', 'info');
                return;
            }

            data.forEach(vehicle => {
                const row = vehicleTableBody.insertRow();
                row.className = 'hover:bg-blue-50 transition duration-150';
                
                row.insertCell().textContent = vehicle.placa || 'N/A';
                row.insertCell().textContent = vehicle.marca || 'N/A';
                row.insertCell().textContent = vehicle.color || 'N/A';
                row.insertCell().textContent = vehicle.tipo_vehiculo || 'N/A';

                const conductorName = (vehicle.conductor && vehicle.conductor.primer_nombre) 
                    ? `${vehicle.conductor.primer_nombre} ${vehicle.conductor.apellidos}`
                    : vehicle.conductor_cedula || 'N/A'; 
                row.insertCell().textContent = conductorName;

                const propietarioName = (vehicle.propietario && vehicle.propietario.primer_nombre) 
                    ? `${vehicle.propietario.primer_nombre} ${vehicle.propietario.apellidos}`
                    : vehicle.propietario_cedula || 'N/A'; 
                row.insertCell().textContent = propietarioName;
            });

            tableWrapper.classList.remove('hidden');
            showStatusMessage(`Se cargaron ${data.length} registros de vehículos.`, 'success');
        }

        async function fetchVehicleList(isRecarga = false) {
            clearTable();
            hideStatusMessage();
            
            showStatusMessage(isRecarga ? 'Recargando lista de vehículos...' : 'Cargando lista de vehículos...', 'loading');

            try {
                const response = await fetch(API_BASE_URL + 'ListadoV', {
                    method: 'GET',
                    headers: { 'Content-Type': 'application/json' }
                });

                const result = await response.json();

                if (response.ok && Array.isArray(result)) {
                    renderVehicleList(result);
                } else if (response.status === 404 || (result && result.status === 404)) {
                    showStatusMessage(result.message || 'No se encontraron vehículos registrados.', 'info');
                } else {
                    const errorMessage = result.message || 'Error desconocido al obtener el listado.';
                    showStatusMessage(`Error: ${errorMessage}`, 'error');
                    console.error('Detalle del error de API:', result);
                }

            } catch (error) {
                showStatusMessage(`Error de conexión con la API: ${error.message}. Asegúrese de que Laravel esté corriendo.`, 'error');
                console.error('Error de conexión:', error);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            fetchVehicleList();
        });
    </script>
</body>

</html>