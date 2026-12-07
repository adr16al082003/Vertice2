<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('img/ministerio.jpeg') }}">
    <title>Inj - Gerencia de Proyectos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100  min-h-screen py-10 px-4">
    @yield('content')
</body>
</html>