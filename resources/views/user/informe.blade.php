<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intrared - Consultas y Listados</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .button-base {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            border-radius: 1rem;
            transition: all 0.3s ease-in-out;
            text-align: center;
            min-height: 100px;
        }

        .button-base:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-4xl bg-white p-8 md:p-12 rounded-3xl shadow-2xl">

        <h1 class="text-3xl md:text-4xl font-extrabold text-blue-700 text-center mb-2">
            Módulo de Consultas y Reportes
        </h1>
        <p class="text-center text-gray-600 mb-8 text-lg">
            Seleccione el tipo de listado o búsqueda específica que desea realizar.
        </p>

        <div class="text-center mb-8">
            <button onclick="navigate('/')"
                class="bg-gray-200 text-gray-700 hover:bg-blue-600 hover:text-white px-4 py-2 rounded-lg text-sm font-semibold transition duration-150">
                &larr; Volver al Menú Principal
            </button>
        </div>


        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <button onclick="navigate('/informe/listadovehiculos')"
                class="button-base bg-green-500 hover:bg-green-600 text-white shadow-lg shadow-green-200">
                <span class="text-2xl mb-1">📋</span>
                <span class="text-lg font-bold">Listado de Vehículos</span>
                <span class="text-xs opacity-80 mt-1">Toda la flota registrada.</span>
            </button>

            <button onclick="navigate('/informe/listadousuarios')"
                class="button-base bg-indigo-500 hover:bg-indigo-600 text-white shadow-lg shadow-indigo-200">
                <span class="text-2xl mb-1">👥</span>
                <span class="text-lg font-bold">Listado de Personas</span>
                <span class="text-xs opacity-80 mt-1">Todos los usuarios (C/P).</span>
            </button>

            <button onclick="navigate('/informe/buscarcedula')"
                class="button-base bg-blue-500 hover:bg-blue-600 text-white shadow-lg shadow-blue-200">
                <span class="text-2xl mb-1">🆔</span>
                <span class="text-lg font-bold">Buscar Persona (Cédula)</span>
                <span class="text-xs opacity-80 mt-1">Consulta por número de documento.</span>
            </button>

            <button onclick="navigate('/informe/buscarplaca')"
                class="button-base bg-red-500 hover:bg-red-600 text-white shadow-lg shadow-red-200">
                <span class="text-2xl mb-1">🚨</span>
                <span class="text-lg font-bold">Buscar Carro</span>
                <span class="text-xs opacity-80 mt-1">Consulta rápida por placa.</span>
            </button>
            
            <button onclick="navigate('/informe/placa')"
                class="button-base bg-purple-700 hover:bg-purple-800 text-white shadow-lg shadow-purple-300">
                <span class="text-2xl mb-1">📰</span>
                <span class="text-lg font-bold">Informe Detallado (Placa)</span>
                <span class="text-xs opacity-80 mt-1">Vehículo, Conductor y Propietario.</span>
            </button>
        </div>

    </div>

    <script>
        function navigate(url) {
            window.location.href = url;
        }
    </script>
</body>

</html>