<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intrared - Buscar Persona</title>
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

    <div class="w-full max-w-2xl bg-white p-8 md:p-12 rounded-3xl shadow-2xl">

        <h1 class="text-3xl md:text-4xl font-extrabold text-blue-700 text-center mb-2">
            Buscar Persona por Cédula
        </h1>
        <p class="text-center text-gray-600 mb-8 text-lg">
            Ingrese el número de cédula para obtener la información personal.
        </p>

        <div class="text-center mb-8">
            <button onclick="navigate('/informe')"
                class="bg-gray-200 text-gray-700 hover:bg-blue-600 hover:text-white px-4 py-2 rounded-lg text-sm font-semibold transition duration-150">
                &larr; Volver a Consultas
            </button>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-4 mb-8 p-4 bg-blue-50 rounded-xl">
            <input type="text" id="searchCedula" placeholder="Ingrese la Cédula (Ej: 10203040)"
                class="flex-grow p-3 border border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                maxlength="20">
            <button onclick="searchPerson()" id="searchButton"
                class="bg-blue-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-blue-700 transition duration-300 shadow-md hover:shadow-lg">
                Buscar Persona
            </button>
        </div>

        <div id="statusMessage" class="hidden text-center p-3 rounded-lg font-medium mb-6 transition duration-300"></div>

        <div id="resultCard" class="hidden card bg-white border-l-4 border-blue-600 shadow-xl">
            <h2 class="text-2xl font-bold text-blue-800 mb-4 flex items-center">
                <span class="text-3xl mr-2">👤</span> Datos Personales
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-3 text-sm text-gray-800">
                <div class="col-span-full"><span class="data-label">Cédula:</span> <span id="person-cedula" class="font-mono text-lg text-blue-900"></span></div>
                
                <div><span class="data-label">Primer Nombre:</span> <span id="person-primer_nombre"></span></div>
                <div><span class="data-label">Segundo Nombre:</span> <span id="person-segundo_nombre"></span></div>
                
                <div class="col-span-full"><span class="data-label">Apellidos:</span> <span id="person-apellidos"></span></div>

                <div class="col-span-full"><span class="data-label">Dirección:</span> <span id="person-direccion"></span></div>
                
                <div><span class="data-label">Teléfono:</span> <span id="person-telefono"></span></div>
                <div><span class="data-label">Ciudad:</span> <span id="person-ciudad"></span></div>
            </div>
        </div>

    </div>

    <script>
        const statusMessage = document.getElementById('statusMessage');
        const resultCard = document.getElementById('resultCard');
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
            resultCard.classList.add('hidden');
            document.querySelectorAll('#resultCard span[id]').forEach(el => el.textContent = 'N/A');
        }

        function navigate(url) {
            window.location.href = url;
        }

        function fillPersonData(data) {
            document.getElementById('person-cedula').textContent = data.cedula || 'N/A';
            document.getElementById('person-primer_nombre').textContent = data.primer_nombre || 'N/A';
            document.getElementById('person-segundo_nombre').textContent = data.segundo_nombre || 'N/A';
            document.getElementById('person-apellidos').textContent = data.apellidos || 'N/A';
            document.getElementById('person-direccion').textContent = data.direccion || 'N/A';
            document.getElementById('person-telefono').textContent = data.telefono || 'N/A';
            document.getElementById('person-ciudad').textContent = data.ciudad || 'N/A';
            
            resultCard.classList.remove('hidden');
        }

        async function searchPerson() {
    clearReport();
    hideStatusMessage();
    const cedula = document.getElementById('searchCedula').value.trim();

    if (!cedula) {
        showStatusMessage('Por favor, ingrese un número de cédula.', 'info');
        return;
    }
    
    showStatusMessage(`Buscando persona con cédula: ${cedula}...`, 'loading');
    searchButton.disabled = true;

    try {
        const response = await fetch(API_BASE_URL + 'Persona/' + cedula, {
            method: 'GET',
            headers: { 'Content-Type': 'application/json' }
        });

        const result = await response.json();
        searchButton.disabled = false;

        if (response.ok && result.persona) {
            fillPersonData(result.persona);
            showStatusMessage(`¡Información de la persona con cédula ${cedula} encontrada exitosamente!`, 'success');
        } else if (response.status === 404 || (result && result.message === 'Persona no encontrada')) {
            showStatusMessage(`Persona con cédula "${cedula}" no encontrada. Verifique la cédula e intente de nuevo.`, 'error');
        } else {
            const errorMessage = result.message || 'Error desconocido al obtener la información.';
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