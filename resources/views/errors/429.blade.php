{{-- resources/views/errors/429.blade.php --}}
@extends('errors::minimal')

@section('title', '429 - Demasiadas Solicitudes')
@section('code', '429')
@section('message', 'Has realizado demasiadas solicitudes. Por favor, espera un momento.')

@section('content')
<div class="error-429-fullscreen" style="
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
    background: radial-gradient(circle at 30% 70%, #1f2937 0%, #111827 100%);
    font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    overflow-y: auto;
    padding: 20px;
">
    <!-- Elementos decorativos de límite/velocidad -->
    <div style="
        position: absolute;
        top: 10%;
        right: 15%;
        width: 300px;
        height: 300px;
        background: rgba(139, 92, 246, 0.08);
        border-radius: 50%;
        filter: blur(80px);
        pointer-events: none;
    "></div>
    
    <div style="
        position: absolute;
        bottom: 20%;
        left: 10%;
        width: 350px;
        height: 350px;
        background: rgba(139, 92, 246, 0.05);
        border-radius: 50%;
        filter: blur(90px);
        pointer-events: none;
    "></div>
    
    <!-- Iconos decorativos de límite/velocidad (solo visuales) -->
    <div style="
        position: absolute;
        top: 15%;
        left: 20%;
        font-size: 120px;
        opacity: 0.03;
        transform: rotate(15deg);
        pointer-events: none;
        color: #8b5cf6;
    ">⚡</div>
    
    <div style="
        position: absolute;
        bottom: 25%;
        right: 15%;
        font-size: 150px;
        opacity: 0.03;
        transform: rotate(-10deg);
        pointer-events: none;
        color: #8b5cf6;
    ">🚦</div>
    
    <div style="
        position: absolute;
        top: 40%;
        right: 25%;
        font-size: 100px;
        opacity: 0.03;
        transform: rotate(20deg);
        pointer-events: none;
        color: #8b5cf6;
    ">📊</div>
    
    <div style="
        position: absolute;
        bottom: 15%;
        left: 25%;
        font-size: 90px;
        opacity: 0.03;
        transform: rotate(-5deg);
        pointer-events: none;
        color: #8b5cf6;
    ">⏱️</div>

    <!-- Patrón de líneas de velocidad -->
    <div style="
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: repeating-linear-gradient(
            45deg,
            rgba(139, 92, 246, 0.02) 0px,
            rgba(139, 92, 246, 0.02) 10px,
            transparent 10px,
            transparent 20px
        );
        pointer-events: none;
        animation: moveStripes 20s linear infinite;
    "></div>

    <!-- Contenido principal -->
    <div style="
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 900px;
        text-align: center;
        animation: fadeInUp 0.8s ease forwards;
    ">
        <!-- Código 429 con animación -->
        <div style="
            font-size: clamp(120px, 25vw, 220px);
            font-weight: 900;
            line-height: 1;
            margin-bottom: 0.5rem;
            position: relative;
            display: inline-block;
        ">
            <span style="
                background: linear-gradient(135deg, #a78bfa 0%, #8b5cf6 50%, #7c3aed 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                text-shadow: 0 0 40px rgba(139, 92, 246, 0.4);
                animation: pulse 2s ease-in-out infinite;
                display: inline-block;
                position: relative;
            ">
                429
                <span style="
                    position: absolute;
                    top: -30px;
                    right: -60px;
                    font-size: 80px;
                    animation: lightning 1.5s ease-in-out infinite;
                    display: inline-block;
                    transform-origin: center;
                    filter: drop-shadow(0 0 15px rgba(139, 92, 246, 0.5));
                ">⚡</span>
            </span>
        </div>
        
        <!-- Título -->
        <h1 style="
            font-size: clamp(28px, 5vw, 48px);
            font-weight: 700;
            color: #f3f4f6;
            margin: 1rem 0 0.5rem;
            letter-spacing: -0.5px;
        ">
            ¡Demasiadas Solicitudes!
        </h1>
        
        <!-- Mensaje descriptivo principal -->
        <p style="
            font-size: clamp(16px, 3vw, 20px);
            color: #9ca3af;
            max-width: 650px;
            margin: 1rem auto;
            line-height: 1.7;
            padding: 0 20px;
        ">
            Has superado el límite de solicitudes permitidas en un período de tiempo.<br>
            Por favor, espera antes de realizar más peticiones.
        </p>
        
        <!-- Medidor de límite visual -->
        <div style="
            background: rgba(31, 41, 55, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid #374151;
            border-radius: 30px;
            padding: 2rem;
            margin: 2rem auto;
            max-width: 550px;
            box-shadow: 0 25px 30px -10px rgba(0, 0, 0, 0.5);
            border-left: 4px solid #8b5cf6;
        ">
            <!-- Barra de progreso de límite -->
            <div style="margin-bottom: 25px;">
                <div style="display: flex; justify-content: space-between; color: #9ca3af; font-size: 14px; margin-bottom: 8px;">
                    <span>Límite de solicitudes</span>
                    <span style="color: #8b5cf6; font-weight: 600;">EXCEDIDO</span>
                </div>
                <div style="
                    width: 100%;
                    height: 12px;
                    background: #374151;
                    border-radius: 6px;
                    overflow: hidden;
                ">
                    <div style="
                        width: 100%;
                        height: 100%;
                        background: linear-gradient(90deg, #8b5cf6, #ec4899);
                        border-radius: 6px;
                        animation: pulseWidth 2s ease-in-out infinite;
                    "></div>
                </div>
            </div>
            
            <!-- Información de límite -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; text-align: center; margin-bottom: 20px;">
                <div style="background: #1f2937; padding: 15px; border-radius: 16px;">
                    <div style="color: #8b5cf6; font-size: 28px; font-weight: 700; margin-bottom: 5px;">60</div>
                    <div style="color: #9ca3af; font-size: 13px;">SOLICITUDES POR MINUTO</div>
                </div>
                <div style="background: #1f2937; padding: 15px; border-radius: 16px;">
                    <div style="color: #ec4899; font-size: 28px; font-weight: 700; margin-bottom: 5px;">30s</div>
                    <div style="color: #9ca3af; font-size: 13px;">TIEMPO DE ESPERA</div>
                </div>
            </div>
            
            <!-- Cuenta regresiva visual -->
            <div style="
                background: #111827;
                border-radius: 50px;
                padding: 15px 25px;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 15px;
                border: 1px solid #374151;
            ">
                <span style="color: #8b5cf6; font-size: 24px;">⏳</span>
                <span style="color: #e5e7eb; font-size: 16px;">Tiempo recomendado de espera:</span>
                <span style="color: #8b5cf6; font-size: 24px; font-weight: 700; font-family: monospace;" id="countdown">30</span>
                <span style="color: #9ca3af;">segundos</span>
            </div>
        </div>
        
        <!-- Botones de acción -->
        <div style="
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin: 2.5rem 0 1.5rem;
            flex-wrap: wrap;
        ">
            <!-- Botón para reintentar (con disable temporal simulado) -->
            <button 
               id="retryButton"
               onclick="simulateRetry()"
               style="
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: clamp(14px, 3vw, 18px) clamp(28px, 5vw, 45px);
                background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
                color: white;
                text-decoration: none;
                border-radius: 50px;
                font-weight: 600;
                font-size: clamp(14px, 3vw, 16px);
                transition: all 0.3s ease;
                border: none;
                cursor: not-allowed;
                box-shadow: 0 15px 25px -5px rgba(139, 92, 246, 0.4);
                min-width: 200px;
                gap: 12px;
                opacity: 0.7;
               "
               disabled
            >
                <span style="font-size: 24px;">⏱️</span>
                <span id="buttonText">Espera 30 segundos</span>
            </button>
            
            <!-- Botón para ir al inicio -->
            <a href="{{ url('/') }}" 
               style="
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: clamp(14px, 3vw, 18px) clamp(28px, 5vw, 45px);
                background: transparent;
                color: #e5e7eb;
                text-decoration: none;
                border: 2px solid #4b5563;
                border-radius: 50px;
                font-weight: 600;
                font-size: clamp(14px, 3vw, 16px);
                transition: all 0.3s ease;
                cursor: pointer;
                backdrop-filter: blur(5px);
                min-width: 200px;
                gap: 10px;
               "
               onmouseover="this.style.background='#1f2937'; this.style.borderColor='#6b7280'; this.style.transform='translateY(-4px)'; this.style.boxShadow='0 15px 25px -5px rgba(0,0,0,0.3)'"
               onmouseout="this.style.background='transparent'; this.style.borderColor='#4b5563'; this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <span style="font-size: 20px;">🏠</span>
                Ir al Inicio
            </a>
        </div>
        
        <!-- Consejos para evitar el error -->
        <div style="
            margin-top: 2rem;
            display: flex;
            flex-direction: column;
            gap: 15px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        ">
            <div style="display: flex; align-items: center; gap: 12px; color: #9ca3af; background: rgba(31, 41, 55, 0.3); padding: 12px 20px; border-radius: 12px;">
                <span style="color: #8b5cf6; font-size: 20px;">✓</span>
                <span style="font-size: 14px;">Reduce la frecuencia de tus solicitudes</span>
            </div>
            
        
        <!-- Footer con información del error -->
        <div style="
            margin-top: 2.5rem;
            color: #4b5563;
            font-size: 12px;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        ">
            <span>ERROR 429</span>
            <span style="color: #374151;">•</span>
            <span>TOO MANY REQUESTS</span>
            <span style="color: #374151;">•</span>
            <span>RATE LIMIT EXCEEDED</span>
            <span style="color: #374151;">•</span>
            <span>{{ now()->format('H:i:s') }}</span>
        </div>
        
        <!-- Información de rate limiting (solo admin) -->
        @auth
            @if(auth()->user()->isAdmin())
                <div style="
                    margin-top: 1rem;
                    padding: 0.5rem;
                    background: rgba(0, 0, 0, 0.3);
                    border-radius: 4px;
                    font-size: 11px;
                    color: #6b7280;
                    font-family: monospace;
                    text-align: left;
                ">
                    Rate Limit: 60 requests per minute<br>
                    Current requests: 65<br>
                    Client IP: {{ request()->ip() }}<br>
                    User Agent: {{ substr(request()->userAgent(), 0, 50) }}...
                </div>
            @endif
        @endauth
    </div>
</div>

<script>
// Simulación de cuenta regresiva (solo visual)
document.addEventListener('DOMContentLoaded', function() {
    let timeLeft = 30;
    const countdownEl = document.getElementById('countdown');
    const retryButton = document.getElementById('retryButton');
    const buttonText = document.getElementById('buttonText');
    
    const interval = setInterval(() => {
        timeLeft--;
        if (countdownEl) countdownEl.textContent = timeLeft;
        
        if (retryButton) {
            if (timeLeft <= 0) {
                clearInterval(interval);
                retryButton.disabled = false;
                retryButton.style.cursor = 'pointer';
                retryButton.style.opacity = '1';
                retryButton.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
                if (buttonText) buttonText.textContent = 'Reintentar ahora';
                if (countdownEl) countdownEl.textContent = '0';
            } else {
                if (buttonText) buttonText.textContent = `Espera ${timeLeft} segundos`;
            }
        }
    }, 1000);
});

function simulateRetry() {
    alert('🔄 Reintentando solicitud...\n\n(Esta es una simulación. En producción, recargaría la página o reintentaría la petición)');
    // window.location.reload(); // Descomentar para recargar realmente
}
</script>

<style>
    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(40px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes pulse {
        0%, 100% {
            text-shadow: 0 0 30px rgba(139, 92, 246, 0.4);
        }
        50% {
            text-shadow: 0 0 70px rgba(139, 92, 246, 0.8);
        }
    }
    
    @keyframes lightning {
        0%, 100% {
            opacity: 0.8;
            transform: scale(1) rotate(0deg);
        }
        50% {
            opacity: 1;
            transform: scale(1.2) rotate(10deg);
            filter: drop-shadow(0 0 25px rgba(139, 92, 246, 0.8));
        }
    }
    
    @keyframes moveStripes {
        from {
            background-position: 0 0;
        }
        to {
            background-position: 100px 100px;
        }
    }
    
    @keyframes pulseWidth {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.7;
        }
    }
    
    body {
        overflow: hidden;
        margin: 0;
        padding: 0;
    }
    
    @media (max-width: 640px) {
        .error-429-fullscreen > div > div:first-child span span {
            top: -20px;
            right: -40px;
            font-size: 60px !important;
        }
        
        .error-429-fullscreen > div > div:last-child {
            font-size: 10px;
            gap: 8px;
        }
        
        #countdown {
            font-size: 20px !important;
        }
    }
    
    @media (min-width: 2000px) {
        .error-429-fullscreen > div {
            transform: scale(1.2);
        }
    }
</style>
@endsection