{{-- resources/views/errors/403.blade.php --}}
@extends('errors::minimal')

@section('title', '403 - Acceso Prohibido')
@section('code', '403')
@section('message', $exception->getMessage() ?: 'No tienes permisos para acceder a esta página.')

@section('content')
<div class="error-403-fullscreen" style="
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
    background: radial-gradient(circle at 40% 50%, #1f2937 0%, #111827 100%);
    font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    overflow-y: auto;
    padding: 20px;
">
    <!-- Elementos decorativos de prohibición/seguridad -->
    <div style="
        position: absolute;
        top: 15%;
        right: 10%;
        width: 300px;
        height: 300px;
        background: rgba(220, 38, 38, 0.08);
        border-radius: 50%;
        filter: blur(80px);
        pointer-events: none;
    "></div>
    
    <div style="
        position: absolute;
        bottom: 20%;
        left: 5%;
        width: 350px;
        height: 350px;
        background: rgba(220, 38, 38, 0.05);
        border-radius: 50%;
        filter: blur(90px);
        pointer-events: none;
    "></div>
    
    <!-- Iconos decorativos de prohibición (solo visuales) -->
    <div style="
        position: absolute;
        top: 10%;
        left: 15%;
        font-size: 120px;
        opacity: 0.03;
        transform: rotate(10deg);
        pointer-events: none;
        color: #ef4444;
    ">🚫</div>
    
    <div style="
        position: absolute;
        bottom: 15%;
        right: 10%;
        font-size: 150px;
        opacity: 0.03;
        transform: rotate(-15deg);
        pointer-events: none;
        color: #ef4444;
    ">⛔</div>
    
    <div style="
        position: absolute;
        top: 40%;
        left: 20%;
        font-size: 80px;
        opacity: 0.03;
        transform: rotate(25deg);
        pointer-events: none;
        color: #ef4444;
    ">🔞</div>

    <!-- Patrón de rayado diagonal de fondo (efecto prohibido) -->
    <div style="
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: repeating-linear-gradient(
            45deg,
            rgba(220, 38, 38, 0.02) 0px,
            rgba(220, 38, 38, 0.02) 20px,
            transparent 20px,
            transparent 40px
        );
        pointer-events: none;
    "></div>

    <!-- Contenido principal -->
    <div style="
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 900px;
        text-align: center;
        animation: fadeInScale 0.8s ease forwards;
    ">
        <!-- Código 403 con animación y símbolo de prohibido -->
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
                text-shadow: 0 0 40px rgba(239, 68, 68, 0.4);
                animation: warning 2s ease-in-out infinite;
                display: inline-block;
                position: relative;
            ">
                403
                <span style="
                    position: absolute;
                    top: -30px;
                    right: -60px;
                    font-size: 80px;
                    animation: forbiddenShake 3s ease-in-out infinite;
                    display: inline-block;
                    transform-origin: center;
                    filter: drop-shadow(0 0 15px rgba(239, 68, 68, 0.5));
                ">🚫</span>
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
            ¡Acceso Prohibido!
        </h1>
        
        <!-- Mensaje descriptivo principal (puede venir del exception) -->
        <div style="
            background: rgba(31, 41, 55, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid #374151;
            border-radius: 20px;
            padding: 1.5rem 2rem;
            margin: 1.5rem auto;
            max-width: 650px;
            border-left: 4px solid #ef4444;
        ">
            <p style="
                font-size: clamp(16px, 3vw, 18px);
                color: #fca5a5;
                margin: 0;
                line-height: 1.6;
                font-weight: 500;
            ">
                "{{ $exception->getMessage() ?: 'No tienes permisos suficientes para acceder a esta página.' }}"
            </p>
        </div>
        
        <!-- Caja de información de permisos -->
        <div style="
            background: rgba(31, 41, 55, 0.5);
            backdrop-filter: blur(10px);
            border: 1px solid #374151;
            border-radius: 20px;
            padding: 2rem;
            margin: 2rem auto;
            max-width: 550px;
            text-align: left;
        ">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                <span style="
                    background: #ef4444;
                    width: 40px;
                    height: 40px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 20px;
                ">⚠️</span>
                <span style="color: #e5e7eb; font-weight: 600; font-size: 18px;">¿Por qué no puedes acceder?</span>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <div style="display: flex; align-items: center; gap: 12px; color: #9ca3af;">
                    <span style="color: #ef4444; font-size: 20px;">•</span>
                    <span>Tu rol no tiene los permisos necesarios</span>
                </div>
                <div style="display: flex; align-items: center; gap: 12px; color: #9ca3af;">
                    <span style="color: #ef4444; font-size: 20px;">•</span>
                    <span>Esta área está restringida a administradores</span>
                </div>
                <div style="display: flex; align-items: center; gap: 12px; color: #9ca3af;">
                    <span style="color: #ef4444; font-size: 20px;">•</span>
                    <span>Tu sesión actual no tiene autorización</span>
                </div>
                <div style="display: flex; align-items: center; gap: 12px; color: #9ca3af;">
                    <span style="color: #ef4444; font-size: 20px;">•</span>
                    <span>El recurso requiere verificación adicional</span>
                </div>
            </div>
        </div>
        
        <!-- Botones de acción -->
        <div style="
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            flex-wrap: wrap;
        ">
            @auth
                <!-- Si está autenticado pero no tiene permisos -->
                <a href="{{ url('/dashboard') }}" 
                   style="
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    padding: clamp(14px, 3vw, 18px) clamp(28px, 5vw, 45px);
                    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
                    color: white;
                    text-decoration: none;
                    border-radius: 50px;
                    font-weight: 600;
                    font-size: clamp(14px, 3vw, 16px);
                    transition: all 0.3s ease;
                    border: none;
                    cursor: pointer;
                    box-shadow: 0 15px 25px -5px rgba(59, 130, 246, 0.4);
                    min-width: 200px;
                    gap: 10px;
                   "
                   onmouseover="this.style.transform='translateY(-4px) scale(1.02)'; this.style.boxShadow='0 25px 30px -5px rgba(59, 130, 246, 0.6)'"
                   onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 15px 25px -5px rgba(59, 130, 246, 0.4)'">
                    <span style="font-size: 20px;">📊</span>
                    Ir a mi Dashboard
                </a>
            @else
                <!-- Si no está autenticado -->
                <a href="{{ route('login') }}" 
                   style="
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    padding: clamp(14px, 3vw, 18px) clamp(28px, 5vw, 45px);
                    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
                    color: white;
                    text-decoration: none;
                    border-radius: 50px;
                    font-weight: 600;
                    font-size: clamp(14px, 3vw, 16px);
                    transition: all 0.3s ease;
                    border: none;
                    cursor: pointer;
                    box-shadow: 0 15px 25px -5px rgba(59, 130, 246, 0.4);
                    min-width: 200px;
                    gap: 10px;
                   "
                   onmouseover="this.style.transform='translateY(-4px) scale(1.02)'; this.style.boxShadow='0 25px 30px -5px rgba(59, 130, 246, 0.6)'"
                   onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 15px 25px -5px rgba(59, 130, 246, 0.4)'">
                    <span style="font-size: 20px;">🔑</span>
                    Iniciar Sesión
                </a>
            @endauth
            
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
        
        <!-- Botón para contactar soporte -->
        <div style="margin-top: 1.5rem;">
            <a href="mailto:soporte@tudominio.com" style="
                color: #6b7280;
                text-decoration: none;
                font-size: 14px;
                transition: color 0.3s ease;
                display: inline-flex;
                align-items: center;
                gap: 5px;
            " onmouseover="this.style.color='#9ca3af'" onmouseout="this.style.color='#6b7280'">
                <span style="font-size: 16px;">📧</span>
                ¿Crees que es un error? Contacta a soporte
            </a>
        </div>
        
        <!-- Footer con información del error -->
        <div style="
            margin-top: 2.5rem;
            color: #4b5563;
            font-size: 13px;
            letter-spacing: 1px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        ">
            <span>ERROR 403</span>
            <span style="color: #374151;">•</span>
            <span>ACCESO PROHIBIDO</span>
            <span style="color: #374151;">•</span>
            <span>IP: {{ request()->ip() }}</span>
            <span style="color: #374151;">•</span>
            <span>{{ date('Y-m-d H:i') }}</span>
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
    
    @keyframes warning {
        0%, 100% {
            text-shadow: 0 0 30px rgba(239, 68, 68, 0.4);
        }
        50% {
            text-shadow: 0 0 70px rgba(239, 68, 68, 0.8);
        }
    }
    
    @keyframes forbiddenShake {
        0%, 100% {
            transform: rotate(0deg) scale(1);
        }
        25% {
            transform: rotate(10deg) scale(1.1);
        }
        75% {
            transform: rotate(-10deg) scale(1.1);
        }
    }
    
    @keyframes pulse {
        0%, 100% {
            opacity: 0.5;
        }
        50% {
            opacity: 1;
        }
    }
    
    body {
        overflow: hidden;
        margin: 0;
        padding: 0;
    }
    
    @media (max-width: 640px) {
        .error-403-fullscreen > div > div:first-child span span {
            top: -20px;
            right: -40px;
            font-size: 60px !important;
        }
        
        .error-403-fullscreen > div > div:last-child {
            font-size: 10px;
            gap: 8px;
        }
    }
    
    @media (min-width: 2000px) {
        .error-403-fullscreen > div {
            transform: scale(1.2);
        }
    }
</style>
@endsection