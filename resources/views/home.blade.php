<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intrared - Panel Principal</title>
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
            padding: 2rem;
            border-radius: 1.5rem;
            transition: all 0.3s ease-in-out;
            text-align: center;
            min-height: 150px;
        }

        .button-base:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 25px -5px rgba(0, 0, 0, 0.1), 0 6px 6px -3px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-3xl bg-white p-8 md:p-12 rounded-3xl shadow-2xl">

        <h1 class="text-3xl md:text-4xl font-extrabold text-indigo-700 text-center mb-2">
            Intrared - Módulos del Sistema
        </h1>
        
        <h2 class="text-2xl font-semibold text-gray-800 text-center mb-4">
            ¡Bienvenido al panel de gestión!
        </h2>
        
        <p class="text-center text-gray-600 mb-10 text-lg">Seleccione el módulo que desea gestionar.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <button onclick="navigate('/registro')"
                class="button-base bg-indigo-600 hover:bg-indigo-700 text-white shadow-xl shadow-indigo-300">
                <span class="text-3xl mb-2">👤</span>
                <span class="text-xl font-bold">Usuarios</span>
                <span class="text-sm opacity-80 mt-1">Personas, Conductores y Propietarios</span>
            </button>

            <button onclick="navigate('/vehiculo')"
                class="button-base bg-green-600 hover:bg-green-700 text-white shadow-xl shadow-green-300">
                <span class="text-3xl mb-2">🚗</span>
                <span class="text-xl font-bold">Vehículos</span>
                <span class="text-sm opacity-80 mt-1">Gestión de la flota (CRUD)</span>
            </button>

            <button onclick="navigate('/informe')"
                class="button-base bg-purple-600 hover:bg-purple-700 text-white shadow-xl shadow-purple-300">
                <span class="text-3xl mb-2">📄</span>
                <span class="text-xl font-bold">Informes</span>
                <span class="text-sm opacity-80 mt-1">Consultas y Listados</span>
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