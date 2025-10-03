<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intrared - Gestión de Vehículos API</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .container-center {
            max-width: 500px;
        }

        .mode-button-active {
            box-shadow: 0 4px 6px rgba(59, 130, 246, 0.4);
        }

        .search-area {
            transition: all 0.3s ease-in-out;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col items-center py-8 px-4">

    <div class="container-center w-full bg-white p-6 md:p-8 rounded-xl shadow-2xl">

        <div class="flex justify-center mb-6 space-x-2">
            <button id="modeRegisterBtn" onclick="setFormMode('register')"
                class="px-4 py-2 text-sm font-semibold rounded-lg transition duration-150 ease-in-out bg-indigo-500 text-white mode-button-active hover:bg-indigo-600">
                Registrar Nuevo
            </button>
            <button id="modeUpdateBtn" onclick="setFormMode('update')"
                class="px-4 py-2 text-sm font-semibold rounded-lg transition duration-150 ease-in-out bg-gray-200 text-gray-700 hover:bg-gray-300">
                Actualizar Vehículo
            </button>
            <button id="modeDeleteBtn" onclick="setFormMode('delete')"
                class="px-4 py-2 text-sm font-semibold rounded-lg transition duration-150 ease-in-out bg-gray-200 text-gray-700 hover:bg-gray-300">
                Eliminar Vehículo
            </button>
        </div>

        <h1 id="formTitle" class="text-2xl md:text-3xl font-extrabold text-gray-900 text-center mb-6"></h1>

        <div id="updateSearchArea"
            class="search-area transition duration-300 mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg hidden">
            <h2 class="font-bold text-sm text-yellow-700 mb-3">Buscar Placa para editar</h2>
            <div class="flex space-x-2">
                <input type="text" id="searchPlaca" placeholder="Ingrese Placa a editar (Ej: ABC123)"
                    class="flex-1 px-4 py-2 border border-yellow-300 rounded-lg focus:ring-yellow-500 focus:border-yellow-500 transition duration-150">
                <button type="button" onclick="searchVehicleForUpdate()"
                    class="px-6 py-2 font-semibold text-white bg-yellow-500 rounded-lg shadow-md hover:bg-yellow-600 transition duration-150">
                    Buscar
                </button>
            </div>
        </div>

        <div id="deleteArea"
            class="search-area transition duration-300 mb-6 p-4 bg-red-50 border border-red-200 rounded-lg hidden">
            <h2 class="font-bold text-sm text-red-700 mb-3">Ingrese la Placa a eliminar</h2>
            <div class="flex space-x-2">
                <input type="text" id="deletePlacaInput" placeholder="Placa del vehículo a eliminar"
                    class="flex-1 px-4 py-2 border border-red-300 rounded-lg focus:ring-red-500 focus:border-red-500 transition duration-150">
                <button type="button"
                    onclick="deleteVehicleConfirmation(document.getElementById('deletePlacaInput').value)"
                    class="px-6 py-2 font-semibold text-white bg-red-600 rounded-lg shadow-md hover:bg-red-700 transition duration-150">
                    Eliminar
                </button>
            </div>
        </div>

        <form id="vehicleForm" onsubmit="handleFormSubmit(event)" class="space-y-4">
            <div>
                <label for="placa" class="block text-sm font-medium text-gray-700">Placa</label>
                <input type="text" id="placa" name="placa" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                    placeholder="Ej: XYZ987">
            </div>

            <div>
                <label for="color" class="block text-sm font-medium text-gray-700">Color</label>
                <input type="text" id="color" name="color" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                    placeholder="Ej: Rojo">
            </div>

            <div>
                <label for="marca" class="block text-sm font-medium text-gray-700">Marca</label>
                <input type="text" id="marca" name="marca" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                    placeholder="Ej: Mazda, Chevrolet">
            </div>

            <div>
                <label for="tipo_vehiculo" class="block text-sm font-medium text-gray-700">Tipo de Vehículo</label>
                <select id="tipo_vehiculo" name="tipo_vehiculo" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
                    <option value="" disabled selected>Seleccione el tipo</option>
                    <option value="Publico">Público</option>
                    <option value="Particular">Particular</option>
                </select>
                <p class="mt-1 text-xs text-gray-500">Clasificación del servicio del vehículo.</p>
            </div>

            <div>
                <label for="conductor_cedula" class="block text-sm font-medium text-gray-700">Cédula del Conductor</label>
                <input type="text" id="conductor_cedula" name="conductor_cedula" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                    placeholder="Cédula">
                <p class="mt-1 text-xs text-gray-500">Debe ser una cédula de un usuario registrado.</p>
            </div>

            <div>
                <label for="propietario_cedula" class="block text-sm font-medium text-gray-700">Cédula del Propietario</label>
                <input type="text" id="propietario_cedula" name="propietario_cedula" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                    placeholder="Cédula">
                <p class="mt-1 text-xs text-gray-500">Debe ser una cédula de un usuario registrado.</p>
            </div>

            <div class="flex justify-between items-center pt-4">
                <button type="button" onclick="resetForm()"
                    class="px-4 py-2 font-semibold text-gray-700 bg-gray-200 rounded-lg shadow-md hover:bg-gray-300 transition duration-150">
                    Limpiar Formulario
                </button>

                <button type="submit" id="submitButton"
                    class="px-6 py-2 font-bold text-white bg-indigo-600 rounded-lg shadow-xl hover:bg-indigo-700 transition duration-150">
                    Registrar Nuevo Vehículo
                </button>
            </div>
        </form>

        <div id="statusMessage"
            class="mt-6 p-3 rounded-lg text-center font-semibold text-sm transition duration-300 opacity-0 transform translate-y-2">
        </div>

        <div id="loadingIndicator" class="hidden mt-6 text-center text-sm font-medium text-indigo-600">
            Cargando... Por favor, espere.
        </div>

    </div>

    <script>
        const API_BASE_URL = 'http://localhost:8000/api/';

        let currentMode = 'register';
        let placaToUpdate = null;
        let isFormLoadedForUpdate = false;

        function showLoading() {
            document.getElementById('loadingIndicator').classList.remove('hidden');
        }

        function hideLoading() {
            document.getElementById('loadingIndicator').classList.add('hidden');
        }

        function showStatusMessage(message, type = 'info') {
            const statusDiv = document.getElementById('statusMessage');
            statusDiv.textContent = message;
            statusDiv.classList.remove('text-red-700', 'bg-red-100', 'text-green-700', 'bg-green-100', 'text-blue-700',
                'bg-blue-100');

            if (type === 'error') {
                statusDiv.classList.add('text-red-700', 'bg-red-100');
            } else if (type === 'success') {
                statusDiv.classList.add('text-green-700', 'bg-green-100');
            } else {
                statusDiv.classList.add('text-blue-700', 'bg-blue-100');
            }

            statusDiv.classList.remove('opacity-0', 'translate-y-2');

            if (type !== 'error') {
                setTimeout(() => {
                    statusDiv.classList.add('opacity-0', 'translate-y-2');
                    setTimeout(() => statusDiv.textContent = '', 300);
                }, 5000);
            }
        }

       function resetForm() {
    document.getElementById('vehicleForm').reset();
    document.getElementById('deletePlacaInput').value = '';
    document.getElementById('searchPlaca').value = '';

    document.getElementById('statusMessage').classList.add('opacity-0', 'translate-y-2');
    document.getElementById('statusMessage').textContent = '';

    if (currentMode === 'update') {
        isFormLoadedForUpdate = false;
        placaToUpdate = null;
        document.getElementById('placa').disabled = false;
        document.getElementById('submitButton').textContent = 'Buscar Vehículo para Actualizar';
        document.getElementById('submitButton').classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
        document.getElementById('submitButton').classList.add('bg-blue-600', 'hover:bg-blue-700');
    }
}

        function getFormData() {
            const formData = {};
            const fields = ['placa', 'color', 'marca', 'tipo_vehiculo', 'conductor_cedula', 'propietario_cedula'];
            fields.forEach(field => {
                formData[field] = document.getElementById(field).value;
            });
            return formData;
        }

        function setFormData(data) {
            document.getElementById('placa').value = data.placa || '';
            document.getElementById('color').value = data.color || '';
            document.getElementById('marca').value = data.marca || '';
            document.getElementById('tipo_vehiculo').value = data.tipo_vehiculo || '';
            document.getElementById('conductor_cedula').value = data.conductor_cedula || '';
            document.getElementById('propietario_cedula').value = data.propietario_cedula || '';
        }

        function setFormMode(mode) {
            currentMode = mode;
            const title = document.getElementById('formTitle');
            const submitButton = document.getElementById('submitButton');
            const updateSearchArea = document.getElementById('updateSearchArea');
            const deleteArea = document.getElementById('deleteArea');
            const modeRegisterBtn = document.getElementById('modeRegisterBtn');
            const modeUpdateBtn = document.getElementById('modeUpdateBtn');
            const modeDeleteBtn = document.getElementById('modeDeleteBtn');
            const placaInput = document.getElementById('placa');
            const vehicleForm = document.getElementById('vehicleForm');

            resetForm();

            [modeRegisterBtn, modeUpdateBtn, modeDeleteBtn].forEach(btn => {
                btn.classList.remove('mode-button-active', 'bg-indigo-500', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
            });


            if (mode === 'register') {
                title.textContent = 'Formulario de Registro de Vehículo';
                submitButton.textContent = 'Registrar Nuevo Vehículo';
                submitButton.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                submitButton.classList.add('bg-indigo-600', 'hover:bg-indigo-700');
                updateSearchArea.classList.add('hidden');
                deleteArea.classList.add('hidden');
                vehicleForm.classList.remove('hidden');
                placaInput.disabled = false;
                modeRegisterBtn.classList.add('mode-button-active', 'bg-indigo-500', 'text-white');
                modeRegisterBtn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');


            } else if (mode === 'update') {
                title.textContent = 'Actualizar Vehículo';
                submitButton.textContent = 'Buscar Vehículo para Actualizar';
                submitButton.classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
                submitButton.classList.add('bg-blue-600', 'hover:bg-blue-700');
                updateSearchArea.classList.remove('hidden');
                deleteArea.classList.add('hidden');
                vehicleForm.classList.remove('hidden');
                placaInput.disabled = false;
                modeUpdateBtn.classList.add('mode-button-active', 'bg-indigo-500', 'text-white');
                modeUpdateBtn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');

            } else if (mode === 'delete') {
                title.textContent = 'Eliminar Vehículo';
                updateSearchArea.classList.add('hidden');
                deleteArea.classList.remove('hidden');
                vehicleForm.classList.add('hidden');
                modeDeleteBtn.classList.add('mode-button-active', 'bg-indigo-500', 'text-white');
                modeDeleteBtn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
            }
        }

        function handleFormSubmit(event) {
            event.preventDefault();
            if (currentMode === 'register') {
                registerVehicle();
            } else if (currentMode === 'update') {
                if (isFormLoadedForUpdate) {
                    updateVehicle();
                } else {
                    const searchPlacaValue = document.getElementById('searchPlaca').value.trim();
                    if (searchPlacaValue) {
                        searchVehicleForUpdate();
                    } else {
                        showStatusMessage('Por favor, busque un vehículo para actualizar o registre uno nuevo.', 'info');
                    }
                }
            }
        }

        async function registerVehicle() {
            showLoading();
            const vehicleData = getFormData();

            try {
                const response = await fetch(API_BASE_URL + 'RegistrarVehiculos', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(vehicleData)
                });

                const result = await response.json();
                hideLoading();

                if (response.ok && result.status === 201) {
                    showStatusMessage(`¡Vehículo con Placa ${vehicleData.placa} registrado exitosamente!`, 'success');
                    resetForm();
                } else {
                    let errorMessage = result.message || `Error (${response.status}) al registrar.`;

                    if (result.errors) {
                        const errorFields = Object.keys(result.errors).map(key => {
                            return `${key}: ${result.errors[key].join(', ')}`;
                        }).join(' | ');
                        errorMessage = `${errorMessage}. Detalles: ${errorFields}`;
                    }

                    showStatusMessage(errorMessage, 'error');
                    console.error('Detalle del error de registro:', result);
                }
            } catch (error) {
                hideLoading();
                showStatusMessage(`Error de conexión al intentar registrar: ${error.message}`, 'error');
                console.error('Error en la API de registro:', error);
            }
        }

       async function searchVehicleForUpdate() {
    const placa = document.getElementById('searchPlaca').value.trim();
    if (!placa) {
        showStatusMessage('Por favor, ingrese una placa para buscar.', 'error');
        return;
    }

    showLoading();
    
    document.getElementById('vehicleForm').reset();
    document.getElementById('statusMessage').classList.add('opacity-0', 'translate-y-2');
    document.getElementById('statusMessage').textContent = '';

    try {
        const response = await fetch(API_BASE_URL + 'Vehiculos/' + placa, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
            },
        });

        const result = await response.json();
        hideLoading();

        if (response.ok && result.status === 200 && result.vehiculos) {
            const vehicleData = result.vehiculos;
            setFormData(vehicleData);

            placaToUpdate = vehicleData.placa;
            isFormLoadedForUpdate = true;

            document.getElementById('submitButton').textContent = 'Guardar Actualización';
            document.getElementById('submitButton').classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
            document.getElementById('submitButton').classList.add('bg-blue-600', 'hover:bg-blue-700');

            document.getElementById('placa').disabled = true;

            showStatusMessage(`Vehículo ${vehicleData.placa} cargado exitosamente para edición.`, 'success');
        } else {
            showStatusMessage(`Error: ${result.message || 'Vehículo no encontrado.'}`, 'error');
            isFormLoadedForUpdate = false;
            placaToUpdate = null;
            
            document.getElementById('submitButton').textContent = 'Buscar Vehículo para Actualizar';
            document.getElementById('placa').disabled = false;
        }
    } catch (error) {
        hideLoading();
        showStatusMessage(`Error de conexión al intentar buscar: ${error.message}`, 'error');
        console.error('Error en la API de búsqueda:', error);
        isFormLoadedForUpdate = false;
        placaToUpdate = null;
    }
}

        async function updateVehicle() {
            if (!isFormLoadedForUpdate || !placaToUpdate) {
                showStatusMessage('No hay un vehículo cargado para actualizar. Por favor, busque primero.', 'error');
                return;
            }

            showLoading();
            const vehicleData = getFormData();
            const currentPlaca = document.getElementById('placa').value;

            try {
                const response = await fetch(API_BASE_URL + 'ActualizarVehiculos/' + placaToUpdate, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(vehicleData)
                });

                const result = await response.json();
                hideLoading();

                if (response.ok && result.status === 200) {
                    showStatusMessage(`¡Vehículo con Placa ${placaToUpdate} actualizado exitosamente!`, 'success');

                    placaToUpdate = currentPlaca;

                    setTimeout(() => {
                        document.getElementById('searchPlaca').value = currentPlaca;
                        searchVehicleForUpdate();
                    }, 1000);

                } else {
                    let errorMessage = result.message || `Error (${response.status}) al actualizar.`;

                    if (result.errors) {
                        const errorFields = Object.keys(result.errors).map(key => {
                            return `${key}: ${result.errors[key].join(', ')}`;
                        }).join(' | ');
                        errorMessage = `${errorMessage}. Detalles: ${errorFields}`;
                    }

                    showStatusMessage(errorMessage, 'error');
                    console.error('Detalle del error de actualización:', result);
                }
            } catch (error) {
                hideLoading();
                showStatusMessage(`Error de conexión al intentar actualizar: ${error.message}`, 'error');
                console.error('Error en la API de actualización:', error);
            }
        }

        function deleteVehicleConfirmation(placa) {
            const placaToDelete = placa.trim();

            if (!placaToDelete) {
                showStatusMessage('Por favor, ingrese una placa para eliminar.', 'error');
                return;
            }

            const confirmed = prompt(
                `ADVERTENCIA: ¿Está seguro que desea ELIMINAR el vehículo con Placa ${placaToDelete}? Escriba 'SI' para confirmar.`);

            if (confirmed && confirmed.toUpperCase() === 'SI') {
                deleteVehicle(placaToDelete);
            } else if (confirmed !== null) {
                showStatusMessage('Eliminación cancelada.', 'info');
            }
        }

        async function deleteVehicle(placaToDelete) {

            showLoading();

            try {
                const response = await fetch(API_BASE_URL + 'EliminarVehiculos/' + placaToDelete, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                });

                const result = await response.json();
                hideLoading();

                if (response.ok && (result.status === 200)) {
                    showStatusMessage(`¡Vehículo con Placa ${placaToDelete} ELIMINADO exitosamente!`, 'success');

                    document.getElementById('deletePlacaInput').value = '';

                    if (placaToUpdate === placaToDelete) {
                        setFormMode('delete'); 
                        document.getElementById('searchPlaca').value = ''; 
                    }

                } else {
                    showStatusMessage(result.message ||
                        `Error (${response.status}) al eliminar. Asegúrese que la Placa es correcta.`, 'error');
                    console.error('Detalle del error de eliminación:', result);
                }
            } catch (error) {
                hideLoading();
                showStatusMessage(`Error de conexión al intentar eliminar: ${error.message}`, 'error');
                console.error('Error en la API de eliminación:', error);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            setFormMode('register');
        });
    </script>
</body>

</html>