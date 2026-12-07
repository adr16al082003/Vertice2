{{-- resources/views/errors/401.blade.php --}}
@extends('errors::minimal')

@section('title', '401 - No Autorizado')
@section('code', '401')
@section('message', 'Acceso no autorizado.')

@section('content')
<div class="error-401-fullscreen" style="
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
    background: radial-gradient(circle at 70% 30%, #1f2937 0%, #111827 100%);
    font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    overflow-y: auto;
    padding: 20px;
">
    <!-- Elementos decorativos de seguridad/privacidad -->
    <div style="
        position: absolute;
        top: 5%;
        right: 5%;
        width: 300px;
        height: 300px;
        background: rgba(239, 68, 68, 0.08);
        border-radius: 50%;
        filter: blur(80px);
        pointer-events: none;
    "></div>
    
    <div style="
        position: absolute;
        bottom: 10%;
        left: 5%;
        width: 250px;
        height: 250px;
        background: rgba(239, 68, 68, 0.05);
        border-radius: 50%;
        filter: blur(70px);
        pointer-events: none;
    "></div>
    
    <!-- Icono de candado decorativo (solo visual) -->
    <div style="
        position: absolute;
        top: 15%;
        left: 10%;
        font-size: 120px;
        opacity: 0.03;
        transform: rotate(15deg);
        pointer-events: none;
        color: #ef4444;
    ">🔒</div>
    
    <div style="
        position: absolute;
        bottom: 15%;
        right: 10%;
        font-size: 150px;
        opacity: 0.03;
        transform: rotate(-10deg);
        pointer-events: none;
        color: #ef4444;
    ">🔐</div>

    <!-- Contenido principal -->
    <div style="
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 900px;
        text-align: center;
        animation: fadeInScale 0.8s ease forwards;
    ">
        <!-- Código 401 con animación y candado -->
        <div style="
            font-size: clamp(120px, 25vw, 220px);
            font-weight: 900;
            line-height: 1;
            margin-bottom: 0.5rem;
            position: relative;
            display: inline-block;
        ">
            <span style="
                background: linear-gradient(135deg, #f87171 0%, #ef4444 50%, #dc2626 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                text-shadow: 0 0 50px rgba(239, 68, 68, 0.3);
                animation: pulse 2s ease-in-out infinite;
                display: inline-block;
                position: relative;
            ">
                401
                <span style="
                    position: absolute;
                    top: -20px;
                    right: -40px;
                    font-size: 60px;
                    animation: shake 3s ease-in-out infinite;
                    display: inline-block;
                    transform-origin: center;
                ">🔒</span>
            </span>
        </div>
        
        <!-- Título -->
        <h1 style="
            font-size: clamp(28px, 5vw, 48px);
            font-weight: 700;
            color: #f3f4f6;
            margin: 0.5rem 0 1rem;
            letter-spacing: -0.5px;
        ">
            ¡Acceso No Autorizado!
        </h1>
        
        <!-- Mensaje descriptivo -->
        <p style="
            font-size: clamp(16px, 3vw, 20px);
            color: #9ca3af;
            max-width: 700px;
            margin: 1.5rem auto;
            line-height: 1.7;
            padding: 0 20px;
        ">
            No tienes permisos para acceder a esta página.<br>
            Esta área está protegida y requiere autenticación válida.
        </p>
        
        <!-- Caja de información de autenticación -->
        <div style="
            background: rgba(31, 41, 55, 0.5);
            backdrop-filter: blur(10px);
            border: 1px solid #374151;
            border-radius: 20px;
            padding: 1.5rem 2rem;
            margin: 2rem auto;
            max-width: 500px;
            text-align: left;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5);
        ">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                <span style="font-size: 24px;">🔑</span>
                <span style="color: #e5e7eb; font-weight: 600;">¿Necesitas ayuda con el acceso?</span>
            </div>
            
            <p style="color: #9ca3af; margin-bottom: 10px; font-size: 14px;">
                • Verifica que hayas iniciado sesión correctamente
            </p>
            <p style="color: #9ca3af; margin-bottom: 10px; font-size: 14px;">
                • Contacta al administrador si necesitas permisos
            </p>
            <p style="color: #9ca3af; margin-bottom: 5px; font-size: 14px;">
                • Algunas páginas requieren roles específicos
            </p>
        </div>
        
        <!-- Botones de acción -->
        <div style="
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            flex-wrap: wrap;
        ">
            <a href="{{ route('login') }}" 
               style="
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: clamp(14px, 3vw, 18px) clamp(28px, 5vw, 45px);
                background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
                color: white;
                text-decoration: none;
                border-radius: 60px;
                font-weight: 600;
                font-size: clamp(14px, 3vw, 16px);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                border: none;
                cursor: pointer;
                box-shadow: 0 15px 25px -5px rgba(239, 68, 68, 0.4);
                min-width: 200px;
                gap: 10px;
               "
               onmouseover="this.style.transform='translateY(-4px) scale(1.02)'; this.style.boxShadow='0 25px 30px -5px rgba(239, 68, 68, 0.6)'"
               onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 15px 25px -5px rgba(239, 68, 68, 0.4)'">
                <span style="font-size: 20px;">🔑</span>
                Iniciar Sesión
            </a>
            
            
        </div>
        
        <!-- Botón para volver atrás (opcional) -->
        <div style="margin-top: 1.5rem;">
            <a href="javascript:history.back()" style="
                color: #6b7280;
                text-decoration: none;
                font-size: 14px;
                transition: color 0.3s ease;
                display: inline-flex;
                align-items: center;
                gap: 5px;
            " onmouseover="this.style.color='#9ca3af'" onmouseout="this.style.color='#6b7280'">
                <span style="font-size: 16px;">↩️</span>
                Volver a la página anterior
            </a>
        </div>
        
        <!-- Footer con año y código de error -->
        <div style="
            margin-top: 3rem;
            color: #4b5563;
            font-size: 14px;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        ">
            <span>ERROR 401</span>
            <span style="color: #374151;">•</span>
            <span>NO AUTORIZADO</span>
            <span style="color: #374151;">•</span>
            <span>{{ date('Y') }}</span>
        </div>
    </div>
</div>

<style>
    @keyframes fadeInScale {
        0% {
            opacity: 0;
            transform: scale(0.9);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    @keyframes pulse {
        0%, 100% {
            text-shadow: 0 0 30px rgba(239, 68, 68, 0.3);
        }
        50% {
            text-shadow: 0 0 60px rgba(239, 68, 68, 0.6);
        }
    }
    
    @keyframes shake {
        0%, 100% {
            transform: rotate(0deg) scale(1);
        }
        25% {
            transform: rotate(5deg) scale(1.1);
        }
        75% {
            transform: rotate(-5deg) scale(1.1);
        }
    }
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-10px);
        }
    }
    
    /* Asegurar que no haya scroll en el body */
    body {
        overflow: hidden;
        margin: 0;
        padding: 0;
    }
    
    /* Estilos para móviles */
    @media (max-width: 640px) {
        .error-401-fullscreen > div > div:last-child {
            margin-top: 2rem;
            font-size: 10px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .error-401-fullscreen > div > div:first-child span {
            position: relative;
        }
        
        .error-401-fullscreen > div > div:first-child span span {
            position: absolute;
            top: -10px;
            right: -20px;
            font-size: 40px !important;
        }
    }
    
    /* Soporte para pantallas muy grandes */
    @media (min-width: 2000px) {
        .error-401-fullscreen > div {
            transform: scale(1.2);
        }
    }
</style>
@endsection