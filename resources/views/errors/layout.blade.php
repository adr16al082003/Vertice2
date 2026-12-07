{{-- resources/views/vendor/errors/layout.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <style>
        /* Reset completo */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            min-height: 100vh;
            background-color: #111827; /* bg-gray-900 */
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            width: 100%;
            background: linear-gradient(135deg, #111827 0%, #1f2937 100%);
            position: relative;
        }

        /* Contenedor principal que ocupa todo el espacio */
        .full-screen {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100vw;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #111827;
            overflow-y: auto;
            padding: 20px;
        }

        /* Contenido centrado */
        .content {
            text-align: center;
            max-width: 800px;
            width: 100%;
            margin: 0 auto;
            padding: 2rem;
        }

        .title {
            font-size: clamp(80px, 20vw, 180px);
            font-weight: 800;
            line-height: 1;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(59, 130, 246, 0.3);
        }

        .message {
            font-size: clamp(20px, 5vw, 36px);
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #f3f4f6;
        }

        .description {
            font-size: clamp(14px, 3vw, 18px);
            margin-bottom: 2.5rem;
            color: #9ca3af;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
            padding: 0 20px;
        }

        .home-button {
            display: inline-block;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            text-decoration: none;
            padding: clamp(12px, 3vw, 16px) clamp(24px, 5vw, 40px);
            border-radius: 12px;
            font-weight: 500;
            font-size: clamp(14px, 3vw, 16px);
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4);
            margin: 10px;
        }

        .home-button:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 20px 25px -5px rgba(59, 130, 246, 0.5);
        }

        .error-code {
            font-size: 14px;
            font-weight: 400;
            color: #4b5563;
            margin-top: 2rem;
            letter-spacing: 4px;
            text-transform: uppercase;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .content > * {
            animation: fadeIn 0.8s ease forwards;
            opacity: 0;
        }

        .content > *:nth-child(1) { animation-delay: 0.2s; }
        .content > *:nth-child(2) { animation-delay: 0.4s; }
        .content > *:nth-child(3) { animation-delay: 0.6s; }
        .content > *:nth-child(4) { animation-delay: 0.8s; }
        .content > *:nth-child(5) { animation-delay: 1s; }

        @media (max-width: 640px) {
            .full-screen {
                padding: 10px;
            }
            .content {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="full-screen">
        <div class="content">
            <div class="title floating">@yield('code')</div>
            <div class="message">@yield('title')</div>
            <div class="description">@yield('description', 'Lo sentimos, la página que estás buscando no existe o ha sido movida a otra ubicación.')</div>
            <a href="{{ url('/') }}" class="home-button">Volver al Inicio</a>
            <div class="error-code">ERROR 404 • PÁGINA NO ENCONTRADA</div>
        </div>
    </div>
</body>
</html>