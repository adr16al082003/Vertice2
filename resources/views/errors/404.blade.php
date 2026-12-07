{{-- resources/views/errors/404.blade.php --}}
@extends('errors::minimal')

@section('title', '404 - Página No Encontrada')
@section('code', '404')
@section('message', 'La página que buscas no existe o fue movida.')

@section('content')
<div class="error-404-fullscreen" style="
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
    background: radial-gradient(circle at 30% 50%, #1f2937 0%, #111827 100%);
    font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    overflow-y: auto;
    padding: 20px;
">
    <!-- Elementos decorativos -->
    <div style="
        position: absolute;
        top: 10%;
        left: 5%;
        width: 200px;
        height: 200px;
        background: rgba(59, 130, 246, 0.1);
        border-radius: 50%;
        filter: blur(60px);
        pointer-events: none;
    "></div>
    
    <div style="
        position: absolute;
        bottom: 10%;
        right: 5%;
        width: 300px;
        height: 300px;
        background: rgba(59, 130, 246, 0.1);
        border-radius: 50%;
        filter: blur(80px);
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
        <!-- Número 404 con animación -->
        <div style="
            font-size: clamp(120px, 25vw, 220px);
            font-weight: 900;
            line-height: 1;
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        ">
            <span style="
                background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 50%, #2563eb 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                text-shadow: 0 0 50px rgba(59, 130, 246, 0.5);
                animation: float 6s ease-in-out infinite;
                display: inline-block;
            ">404</span>
        </div>
        
        <!-- Título -->
        <h1 style="
            font-size: clamp(28px, 5vw, 48px);
            font-weight: 700;
            color: #f3f4f6;
            margin: 0.5rem 0 1rem;
            letter-spacing: -0.5px;
        ">
            ¡Ups! Página no encontrada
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
            Lo sentimos, la página que estás buscando no existe,<br>
            ha sido eliminada o se movió a otra dirección.
        </p>
        
        <!-- Línea decorativa -->
        <div style="
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #2563eb);
            margin: 2rem auto;
            border-radius: 2px;
        "></div>
        
        <!-- Botones de acción -->
        <div style="
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            flex-wrap: wrap;
        ">
            <a href="{{ url('/') }}" 
               style="
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: clamp(14px, 3vw, 18px) clamp(28px, 5vw, 45px);
                background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
                color: white;
                text-decoration: none;
                border-radius: 60px;
                font-weight: 600;
                font-size: clamp(14px, 3vw, 16px);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                border: none;
                cursor: pointer;
                box-shadow: 0 15px 25px -5px rgba(59, 130, 246, 0.4);
                min-width: 200px;
                gap: 10px;
               "
               onmouseover="this.style.transform='translateY(-4px) scale(1.02)'; this.style.boxShadow='0 25px 30px -5px rgba(59, 130, 246, 0.6)'"
               onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 15px 25px -5px rgba(59, 130, 246, 0.4)'">
                <span style="font-size: 20px;">🏠</span>
                Volver al Inicio
            </a>
            
            <a href="javascript:history.back()" 
               style="
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: clamp(14px, 3vw, 18px) clamp(28px, 5vw, 45px);
                background: transparent;
                color: #e5e7eb;
                text-decoration: none;
                border: 2px solid #4b5563;
                border-radius: 60px;
                font-weight: 600;
                font-size: clamp(14px, 3vw, 16px);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                cursor: pointer;
                backdrop-filter: blur(5px);
                min-width: 200px;
                gap: 10px;
               "
               onmouseover="this.style.background='#1f2937'; this.style.borderColor='#6b7280'; this.style.transform='translateY(-4px)'; this.style.boxShadow='0 15px 25px -5px rgba(0,0,0,0.3)'"
               onmouseout="this.style.background='transparent'; this.style.borderColor='#4b5563'; this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <span style="font-size: 20px;">↩️</span>
                Página Anterior
            </a>
        </div>
        
        <!-- Footer con año -->
        <div style="
            margin-top: 4rem;
            color: #4b5563;
            font-size: 14px;
            letter-spacing: 2px;
            text-transform: uppercase;
        ">
            ERROR 404 • {{ date('Y') }} • TODOS LOS DERECHOS RESERVADOS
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
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-20px);
        }
    }
    
    @keyframes rotate {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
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
        .error-404-fullscreen > div > div:last-child {
            margin-top: 2rem;
            font-size: 12px;
        }
    }
    
    /* Soporte para pantallas muy grandes */
    @media (min-width: 2000px) {
        .error-404-fullscreen > div {
            transform: scale(1.2);
        }
    }
</style>
@endsection