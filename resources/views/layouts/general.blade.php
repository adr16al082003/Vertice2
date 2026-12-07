<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <link rel="icon" type="image/png" href="{{ asset('img/logo5.png') }}">

    <title>Vertice 2 - Vamos a Trabajar</title>
    <!-- Tailwind CSS + Font Awesome + Google Fonts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        html {
            scroll-behavior: smooth;
        }
        /* El body tendrá fondo rose-600 como color principal */
        body {
            background-color: #e11d48; /* rose-600 */
        }
        /* Tarjetas y elementos internos tendrán fondos claros para contraste */
        .card-white {
            background-color: #ffffff;
            transition: all 0.3s ease;
        }
        .card-white:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.3);
        }
        .card-soft {
            background-color: #fff1f2; /* rose-50 */
            transition: all 0.3s ease;
        }
        .card-soft:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 20px -10px rgba(0, 0, 0, 0.2);
        }
        .btn-lime {
            background-color: #84cc16;
            transition: all 0.2s ease;
            color: #1a2e05;
            font-weight: 600;
        }
        .btn-lime:hover {
            background-color: #65a30d;
            transform: scale(1.02);
        }
        .hero-gradient-overlay {
            background: linear-gradient(135deg, #be123c 0%, #e11d48 100%);
        }
        .border-lime {
            border-color: #84cc16;
        }
        .text-lime {
            color: #84cc16;
        }
        .bg-lime-trans {
            background-color: rgba(132, 204, 22, 0.1);
        }
        .section-container {
            background-color: #ffffff;
            border-radius: 2rem;
            margin: 2rem auto;
            box-shadow: 0 25px 35px -12px rgba(0, 0, 0, 0.25);
        }
        .inscripcion-section {
            background-color: #881337; /* rose-800 */
        }
        footer {
            background-color: #1e293b;
        }
    </style>
</head>
<body class="bg-rose-600 text-gray-800">
    @yield('content')
</body>
</html>