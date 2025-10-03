<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intrared - Gestión de Usuarios API</title>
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
                Actualizar Usuario
            </button>
            <button id="modeDeleteBtn" onclick="setFormMode('delete')"
                class="px-4 py-2 text-sm font-semibold rounded-lg transition duration-150 ease-in-out bg-gray-200 text-gray-700 hover:bg-gray-300">
                Eliminar Usuario
            </button>
        </div>

        <h1 id="formTitle" class="text-2xl md:text-3xl font-extrabold text-gray-900 text-center mb-6"></h1>

        <div id="updateSearchArea"
            class="search-area transition duration-300 mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg hidden">
            <h2 class="font-bold text-sm text-yellow-700 mb-3">Buscar Cédula para editar</h2>
            <div class="flex space-x-2">
                <input type="text" id="searchCedula" placeholder="Ingrese Cédula a editar"
                    class="flex-1 px-4 py-2 border border-yellow-300 rounded-lg focus:ring-yellow-500 focus:border-yellow-500 transition duration-150">
                <button type="button" onclick="searchUserForUpdate()"
                    class="px-6 py-2 font-semibold text-white bg-yellow-500 rounded-lg shadow-md hover:bg-yellow-600 transition duration-150">
                    Buscar
                </button>
            </div>
        </div>

        <div id="deleteArea"
            class="search-area transition duration-300 mb-6 p-4 bg-red-50 border border-red-200 rounded-lg hidden">
            <h2 class="font-bold text-sm text-red-700 mb-3">Ingrese la Cédula a eliminar</h2>
            <div class="flex space-x-2">
                <input type="text" id="deleteCedulaInput" placeholder="Cédula del usuario a eliminar"
                    class="flex-1 px-4 py-2 border border-red-300 rounded-lg focus:ring-red-500 focus:border-red-500 transition duration-150">
                <button type="button"
                    onclick="deleteUserConfirmation(document.getElementById('deleteCedulaInput').value)"
                    class="px-6 py-2 font-semibold text-white bg-red-600 rounded-lg shadow-md hover:bg-red-700 transition duration-150">
                    Eliminar
                </button>
            </div>
        </div>

        <form id="userForm" onsubmit="handleFormSubmit(event)" class="space-y-4">
            <div>
                <label for="cedula" class="block text-sm font-medium text-gray-700">Cédula</label>
                <input type="text" id="cedula" name="cedula" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                    placeholder="Número de Cédula" pattern="[0-9]*">
            </div>

            <div>
                <label for="primer_nombre" class="block text-sm font-medium text-gray-700">Primer Nombre</label>
                <input type="text" id="primer_nombre" name="primer_nombre" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                    placeholder="Primer Nombre">
            </div>

            <div>
                <label for="segundo_nombre" class="block text-sm font-medium text-gray-700">Segundo Nombre
                    (Opcional)</label>
                <input type="text" id="segundo_nombre" name="segundo_nombre"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                    placeholder="Segundo Nombre">
            </div>

            <div>
                <label for="apellidos" class="block text-sm font-medium text-gray-700">Apellidos</label>
                <input type="text" id="apellidos" name="apellidos" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                    placeholder="Apellidos Completos">
            </div>

            <div>
                <label for="direccion" class="block text-sm font-medium text-gray-700">Dirección</label>
                <input type="text" id="direccion" name="direccion" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                    placeholder="Dirección de Residencia">
            </div>

            <div>
                <label for="telefono" class="block text-sm font-medium text-gray-700">Teléfono</label>
                <input type="tel" id="telefono" name="telefono" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                    placeholder="Número de Teléfono" pattern="[0-9]*">
            </div>

            <div>
                <label for="ciudad" class="block text-sm font-medium text-gray-700">Ciudad</label>
                <input type="text" id="ciudad" name="ciudad" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                    placeholder="Ciudad de Residencia">
            </div>

            <div class="flex justify-between items-center pt-4">
                <button type="button" onclick="resetForm()"
                    class="px-4 py-2 font-semibold text-gray-700 bg-gray-200 rounded-lg shadow-md hover:bg-gray-300 transition duration-150">
                    Limpiar Formulario
                </button>

                <button type="submit" id="submitButton"
                    class="px-6 py-2 font-bold text-white bg-indigo-600 rounded-lg shadow-xl hover:bg-indigo-700 transition duration-150">
                    Registrar Nuevo Usuario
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
        let cedulaToUpdate = null;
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
            document.getElementById('userForm').reset();
            document.getElementById('deleteCedulaInput').value = '';
            document.getElementById('statusMessage').classList.add('opacity-0', 'translate-y-2');
            document.getElementById('statusMessage').textContent = '';

            if (currentMode === 'update') {
                isFormLoadedForUpdate = false;
                cedulaToUpdate = null;
                document.getElementById('cedula').disabled = false;
                document.getElementById('submitButton').textContent = 'Buscar Usuario para Actualizar';
                document.getElementById('submitButton').classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
                document.getElementById('submitButton').classList.add('bg-blue-600', 'hover:bg-blue-700');

            }
        }

        function getFormData() {
            const formData = {};
            const fields = ['cedula', 'primer_nombre', 'segundo_nombre', 'apellidos', 'direccion', 'telefono', 'ciudad'];
            fields.forEach(field => {
                formData[field] = document.getElementById(field).value;
            });
            return formData;
        }

        function setFormData(data) {
            document.getElementById('cedula').value = data.cedula || '';
            document.getElementById('primer_nombre').value = data.primer_nombre || '';
            document.getElementById('segundo_nombre').value = data.segundo_nombre || '';
            document.getElementById('apellidos').value = data.apellidos || '';
            document.getElementById('direccion').value = data.direccion || '';
            document.getElementById('telefono').value = data.telefono || '';
            document.getElementById('ciudad').value = data.ciudad || '';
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
            const cedulaInput = document.getElementById('cedula');
            const userForm = document.getElementById('userForm');

            resetForm();

            [modeRegisterBtn, modeUpdateBtn, modeDeleteBtn].forEach(btn => {
                btn.classList.remove('mode-button-active', 'bg-indigo-500', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
            });


            if (mode === 'register') {
                title.textContent = 'Formulario de Registro';
                submitButton.textContent = 'Registrar Nuevo Usuario';
                submitButton.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                submitButton.classList.add('bg-indigo-600', 'hover:bg-indigo-700');
                updateSearchArea.classList.add('hidden');
                deleteArea.classList.add('hidden');
                userForm.classList.remove('hidden');
                cedulaInput.disabled = false;
                modeRegisterBtn.classList.add('mode-button-active', 'bg-indigo-500', 'text-white');
                modeRegisterBtn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');


            } else if (mode === 'update') {
                title.textContent = 'Actualizar Usuario';
                submitButton.textContent = 'Buscar Usuario para Actualizar';
                submitButton.classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
                submitButton.classList.add('bg-blue-600', 'hover:bg-blue-700');
                updateSearchArea.classList.remove('hidden');
                deleteArea.classList.add('hidden');
                userForm.classList.remove('hidden');
                cedulaInput.disabled = false;
                modeUpdateBtn.classList.add('mode-button-active', 'bg-indigo-500', 'text-white');
                modeUpdateBtn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');

            } else if (mode === 'delete') {
                title.textContent = 'Eliminar Usuario';
                updateSearchArea.classList.add('hidden');
                deleteArea.classList.remove('hidden');
                userForm.classList.add('hidden');
                modeDeleteBtn.classList.add('mode-button-active', 'bg-indigo-500', 'text-white');
                modeDeleteBtn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
            }
        }

        function handleFormSubmit(event) {
            event.preventDefault();
            if (currentMode === 'register') {
                registerUser();
            } else if (currentMode === 'update') {
                if (isFormLoadedForUpdate) {
                    updateUser();
                } else {
                    const searchCedulaValue = document.getElementById('searchCedula').value.trim();
                    if (searchCedulaValue) {
                        searchUserForUpdate();
                    } else {
                        showStatusMessage('Por favor, busque un usuario para actualizar o registre uno nuevo.', 'info');
                    }
                }
            }
        }

        async function registerUser() {
            showLoading();
            const userData = getFormData();

            try {
                const response = await fetch(API_BASE_URL + 'Usuarios', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(userData)
                });

                const result = await response.json();
                hideLoading();

                if (response.ok && result.status === 201) {
                    showStatusMessage(`¡Usuario con Cédula ${userData.cedula} registrado exitosamente!`, 'success');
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

        async function searchUserForUpdate() {
            const cedula = document.getElementById('searchCedula').value.trim();
            if (!cedula) {
                showStatusMessage('Por favor, ingrese una cédula para buscar.', 'error');
                return;
            }

            showLoading();
            resetForm();

            try {
                const response = await fetch(API_BASE_URL + 'Persona/' + cedula, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                });

                const result = await response.json();
                hideLoading();

                if (response.ok && result.status === 200 && result.persona) {
                    const userData = result.persona;
                    setFormData(userData);

                    cedulaToUpdate = userData.cedula;
                    isFormLoadedForUpdate = true;

                    document.getElementById('submitButton').textContent = 'Guardar Actualización';
                    document.getElementById('submitButton').classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
                    document.getElementById('submitButton').classList.add('bg-blue-600', 'hover:bg-blue-700');

                    document.getElementById('cedula').disabled = true;

                    showStatusMessage(`Usuario ${userData.cedula} cargado exitosamente para edición.`, 'success');
                } else {
                    showStatusMessage(`Error: ${result.message || 'Usuario no encontrado.'}`, 'error');
                    isFormLoadedForUpdate = false;
                    cedulaToUpdate = null;
                }
            } catch (error) {
                hideLoading();
                showStatusMessage(`Error de conexión al intentar buscar: ${error.message}`, 'error');
                console.error('Error en la API de búsqueda:', error);
                isFormLoadedForUpdate = false;
            }
        }

        async function updateUser() {
            if (!isFormLoadedForUpdate || !cedulaToUpdate) {
                showStatusMessage('No hay un usuario cargado para actualizar. Por favor, busque primero.', 'error');
                return;
            }

            showLoading();
            const userData = getFormData();

            const currentCedula = document.getElementById('cedula').value;

            try {
                const response = await fetch(API_BASE_URL + 'ActualizarUsuario/' + cedulaToUpdate, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(userData)
                });

                const result = await response.json();
                hideLoading();

                if (response.ok && result.status === 200) {
                    showStatusMessage(`¡Usuario con Cédula ${cedulaToUpdate} actualizado exitosamente!`, 'success');

                    cedulaToUpdate = currentCedula;

                    setTimeout(() => {
                        document.getElementById('searchCedula').value = currentCedula;
                        searchUserForUpdate();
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

        function deleteUserConfirmation(cedula) {
            const cedulaToDelete = cedula.trim();

            if (!cedulaToDelete) {
                showStatusMessage('Por favor, ingrese una cédula para eliminar.', 'error');
                return;
            }

            const confirmed = prompt(
                `ADVERTENCIA: ¿Está seguro que desea ELIMINAR al usuario con Cédula ${cedulaToDelete}? Escriba 'SI' para confirmar.`);

            if (confirmed && confirmed.toUpperCase() === 'SI') {
                deleteUser(cedulaToDelete);
            } else if (confirmed !== null) {
                showStatusMessage('Eliminación cancelada.', 'info');
            }
        }

        async function deleteUser(cedulaToDelete) {

            showLoading();

            try {
                const response = await fetch(API_BASE_URL + 'EliminarUsuario/' + cedulaToDelete, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                });

                const result = await response.json();
                hideLoading();

                if (response.ok && (result.status === 200)) {
                    showStatusMessage(`¡Usuario con Cédula ${cedulaToDelete} ELIMINADO exitosamente!`, 'success');

                    document.getElementById('deleteCedulaInput').value = '';

                    if (cedulaToUpdate === cedulaToDelete) {
                        setFormMode('delete');
                        document.getElementById('searchCedula').value = '';
                    }

                } else {
                    showStatusMessage(result.message ||
                        `Error (${response.status}) al eliminar. Asegúrese que la Cédula es correcta.`, 'error');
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