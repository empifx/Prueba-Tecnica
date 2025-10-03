<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intrared - Informe Detallado</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .card {
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .data-label {
            font-weight: 600;
            color: #4B5563; 
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <script>
        const API_BASE_URL = 'http://localhost:8000/api/'; 
    </script>

    <div class="w-full max-w-4xl bg-white p-8 md:p-12 rounded-3xl shadow-2xl">

        <h1 class="text-3xl md:text-4xl font-extrabold text-purple-700 text-center mb-2">
            Informe Detallado de Vehículo
        </h1>
        <p class="text-center text-gray-600 mb-8 text-lg">
            Ingrese la placa para ver el vehículo, su conductor y su propietario.
        </p>

        <div class="text-center mb-8">
            <button onclick="navigate('/informe')"
                class="bg-gray-200 text-gray-700 hover:bg-blue-600 hover:text-white px-4 py-2 rounded-lg text-sm font-semibold transition duration-150">
                &larr; Volver a Consultas
            </button>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-4 mb-8 p-4 bg-purple-50 rounded-xl">
            <input type="text" id="searchPlaca" placeholder="Ingrese la Placa (Ej: XYZ-123)"
                class="flex-grow p-3 border border-purple-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition duration-150 uppercase"
                maxlength="10">
            <button onclick="generateReport()" id="searchButton"
                class="bg-purple-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-purple-700 transition duration-300 shadow-md hover:shadow-lg">
                Generar Informe
            </button>
        </div>

        <div id="statusMessage" class="hidden text-center p-3 rounded-lg font-medium mb-6 transition duration-300"></div>

        <div id="reportContainer" class="hidden grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div id="vehicleCard" class="card bg-purple-100 border-l-4 border-purple-600">
                <h2 class="text-xl font-bold text-purple-800 mb-4 flex items-center">
                    <span class="text-2xl mr-2">🚗</span> Vehículo
                </h2>
                <div class="space-y-2 text-sm text-gray-800">
                    <div><span class="data-label">Placa:</span> <span id="vehicle-placa" class="font-mono text-lg text-purple-900"></span></div>
                    <div><span class="data-label">Marca:</span> <span id="vehicle-marca"></span></div>
                    <div><span class="data-label">Color:</span> <span id="vehicle-color"></span></div>
                    <div><span class="data-label">Tipo:</span> <span id="vehicle-tipo"></span></div>
                </div>
            </div>

            <div id="conductorCard" class="card bg-blue-100 border-l-4 border-blue-600">
                <h2 class="text-xl font-bold text-blue-800 mb-4 flex items-center">
                    <span class="text-2xl mr-2">👨‍✈️</span> Conductor
                </h2>
                <div class="space-y-2 text-sm text-gray-800">
                    <div><span class="data-label">Nombre Completo:</span> <span id="conductor-nombre" class="font-medium text-blue-900"></span></div>
                    <div><span class="data-label">Cédula:</span> <span id="conductor-cedula"></span></div>
                    <div><span class="data-label">Teléfono:</span> <span id="conductor-telefono"></span></div>
                </div>
            </div>

            <div id="ownerCard" class="card bg-indigo-100 border-l-4 border-indigo-600">
                <h2 class="text-xl font-bold text-indigo-800 mb-4 flex items-center">
                    <span class="text-2xl mr-2">👤</span> Propietario
                </h2>
                <div class="space-y-2 text-sm text-gray-800">
                    <div><span class="data-label">Nombre Completo:</span> <span id="owner-nombre" class="font-medium text-indigo-900"></span></div>
                    <div><span class="data-label">Cédula:</span> <span id="owner-cedula"></span></div>
                    <div><span class="data-label">Teléfono:</span> <span id="owner-telefono"></span></div>
                </div>
            </div>

        </div>

    </div>

    <script>
        const statusMessage = document.getElementById('statusMessage');
        const reportContainer = document.getElementById('reportContainer');
        const searchButton = document.getElementById('searchButton');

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

        function clearReport() {
            reportContainer.classList.add('hidden');
            document.querySelectorAll('#reportContainer span[id]').forEach(el => el.textContent = 'N/A');
        }

        function navigate(url) {
            window.location.href = url;
        }

        function fillReportData(data) {
            document.getElementById('vehicle-placa').textContent = data.placa || 'N/A';
            document.getElementById('vehicle-marca').textContent = data.marca || 'N/A';
            document.getElementById('vehicle-color').textContent = data.color || 'N/A';
            document.getElementById('vehicle-tipo').textContent = data.tipo_vehiculo || 'N/A';

            document.getElementById('conductor-nombre').textContent = data.conductor_nombre_completo || 'N/A';
            document.getElementById('conductor-cedula').textContent = data.conductor_cedula || 'N/A';
            document.getElementById('conductor-telefono').textContent = data.conductor_telefono || 'N/A';

            document.getElementById('owner-nombre').textContent = data.propietario_nombre_completo || 'N/A';
            document.getElementById('owner-cedula').textContent = data.propietario_cedula || 'N/A';
            document.getElementById('owner-telefono').textContent = data.propietario_telefono || 'N/A';

            reportContainer.classList.remove('hidden');
        }

        async function generateReport() {
            clearReport();
            hideStatusMessage();
            const placa = document.getElementById('searchPlaca').value.trim().toUpperCase();

            if (!placa) {
                showStatusMessage('Por favor, ingrese un número de placa.', 'info');
                return;
            }
            
            showStatusMessage(`Buscando informe para placa: ${placa}...`, 'loading');
            searchButton.disabled = true;

            try {
                const response = await fetch(API_BASE_URL + 'informe/' + placa, {
                    method: 'GET',
                    headers: { 'Content-Type': 'application/json' }
                });

                const result = await response.json();
                searchButton.disabled = false;

                if (response.ok && result.success) {
                    fillReportData(result.data);
                    showStatusMessage(`¡Informe generado exitosamente para la placa ${placa}!`, 'success');
                } else if (response.status === 404 || (result && result.message === 'Vehículo no encontrado')) {
                    showStatusMessage(`Vehículo con placa "${placa}" no encontrado. Verifique la placa e intente de nuevo.`, 'error');
                } else {
                    const errorMessage = result.message || 'Error desconocido al obtener el informe.';
                    showStatusMessage(`Error: ${errorMessage}`, 'error');
                    console.error('Detalle del error de API:', result);
                }

            } catch (error) {
                searchButton.disabled = false;
                showStatusMessage(`Error de conexión con la API: ${error.message}. Asegúrese de que Laravel esté corriendo.`, 'error');
                console.error('Error de conexión:', error);
            }
        }
    </script>
</body>

</html>