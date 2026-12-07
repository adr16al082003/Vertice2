{{-- resources/views/vendor/errors/minimal.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=yes">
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
            background-color: #111827;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif;
            overflow-x: hidden;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            width: 100%;
            background: radial-gradient(circle at center, #1f2937 0%, #111827 100%);
            position: relative;
        }

        /* Contenedor que ocupa toda la pantalla */
        .full-height {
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
            overflow-y: auto;
        }

        /* Overlay con patrón de grid */
        .full-height::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                linear-gradient(rgba(59, 130, 246, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59, 130, 246, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            pointer-events: none;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            position: relative;
            z-index: 1;
        }

        .error-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            width: 100%;
            min-height: 100%;
        }

        .error-code {
            font-size: clamp(120px, 25vw, 220px);
            font-weight: 900;
            line-height: 1;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 50%, #2563eb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 50px rgba(59, 130, 246, 0.3);
            letter-spacing: -5px;
        }

        .error-title {
            font-size: clamp(24px, 5vw, 42px);
            font-weight: 700;
            color: #f3f4f6;
            margin: 1rem 0 0.5rem;
            letter-spacing: -0.5px;
        }

        .error-message {
            font-size: clamp(16px, 3vw, 20px);
            color: #9ca3af;
            max-width: 700px;
            margin: 1.5rem auto;
            line-height: 1.7;
            padding: 0 20px;
        }

        .button-group {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            flex-wrap: wrap;
            width: 100%;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: clamp(12px, 3vw, 16px) clamp(24px, 5vw, 40px);
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: clamp(14px, 3vw, 16px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
            min-width: 180px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-primary:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 20px 30px -5px rgba(59, 130, 246, 0.5);
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-secondary {
            background: transparent;
            color: #e5e7eb;
            border: 2px solid #4b5563;
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            background: #1f2937;
            border-color: #6b7280;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.3);
        }

        /* Animaciones */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes glow {
            0%, 100% { text-shadow: 0 0 30px rgba(59, 130, 246, 0.3); }
            50% { text-shadow: 0 0 60px rgba(59, 130, 246, 0.6); }
        }

        .error-code {
            animation: slideIn 0.8s ease forwards, glow 3s ease-in-out infinite;
            opacity: 0;
        }

        .error-title {
            animation: slideIn 0.8s ease 0.2s forwards;
            opacity: 0;
        }

        .error-message {
            animation: slideIn 0.8s ease 0.4s forwards;
            opacity: 0;
        }

        .button-group {
            animation: slideIn 0.8s ease 0.6s forwards;
            opacity: 0;
        }

        @media (max-width: 480px) {
            .btn {
                width: 100%;
                max-width: 280px;
            }
            
            .button-group {
                flex-direction: column;
                align-items: center;
            }
            
            .error-code {
                letter-spacing: -2px;
            }
        }

        /* Soporte para pantallas muy grandes */
        @media (min-width: 2000px) {
            .error-code {
                font-size: 300px;
            }
            
            .error-title {
                font-size: 60px;
            }
            
            .error-message {
                font-size: 28px;
                max-width: 1000px;
            }
            
            .btn {
                font-size: 20px;
                padding: 20px 50px;
            }
        }
    </style>
</head>
<body>
    <div class="full-height">
        <div class="container">
            <div class="error-container">
                <div class="error-code">@yield('code')</div>
                <h1 class="error-title">@yield('title')</h1>
                <div class="error-message">
                    @yield('message', 'Lo sentimos, no pudimos encontrar la página que estás buscando. Ha sido movida o nunca existió.')
                </div>
                <div class="button-group">
                    <a href="{{ url('/') }}" class="btn btn-primary">
                        <span>🏠 Volver al Inicio</span>
                    </a>
                    <a href="javascript:history.back()" class="btn btn-secondary">
                        <span>↩️ Página Anterior</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>