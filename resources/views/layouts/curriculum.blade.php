<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('img/ministerio.jpeg') }}">
    <title>Inj - Gerencia de Proyectos</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo5.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Fondo neumórfico rosado */
        body {
            background: #fce7f0;
        }
        .neu-card {
            background: #fce7f0;
            border-radius: 24px;
            box-shadow: 8px 8px 20px #e3c3d1,
                       -8px -8px 20px #ffffff;
        }
        .neu-input {
            background: #fce7f0;
            border: none;
            border-radius: 14px;
            box-shadow: inset 5px 5px 10px #e3c3d1,
                        inset -5px -5px 10px #ffffff;
            padding: 12px 16px;
            width: 100%;
            outline: none;
            color: #4a4a4a;
            transition: all .2s;
        }
        .neu-input:focus {
            box-shadow: inset 3px 3px 6px #e3c3d1,
                        inset -3px -3px 6px #ffffff,
                        0 0 0 2px #a3e635;
        }
        .neu-btn {
            background: linear-gradient(135deg, #f9a8d4, #a3e635);
            border-radius: 16px;
            box-shadow: 6px 6px 14px #e3c3d1,
                       -6px -6px 14px #ffffff;
            color: #fff;
            font-weight: 700;
            padding: 14px 32px;
            transition: all .2s;
        }
        .neu-btn:hover {
            box-shadow: inset 4px 4px 8px rgba(0,0,0,.1),
                        inset -4px -4px 8px rgba(255,255,255,.5);
            transform: translateY(1px);
        }
        .neu-btn-sm {
            background: #a3e635;
            color: #fff;
            border-radius: 10px;
            padding: 8px 16px;
            box-shadow: 3px 3px 8px #e3c3d1, -3px -3px 8px #ffffff;
            font-size: 13px;
            font-weight: 600;
        }
        .neu-title {
            color: #be185d;
            font-weight: 800;
        }
    </style>
</head>

<body class="bg-gray-900 min-h-screen py-10 px-4">
    @yield('content')
</body>
</html>