{{-- resources/views/errors/503-simple.blade.php --}}
@extends('errors::minimal')

@section('title', '503 - Servicio No Disponible')
@section('code', '503')
@section('message', 'Servicio en mantenimiento.')

@section('content')
<div style="
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    width: 100vw;
    height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: #111827;
    padding: 20px;
    font-family: system-ui, -apple-system, sans-serif;
">
    <div style="text-align: center; max-width: 500px;">
        <div style="
            font-size: 70px;
            margin-bottom: 20px;
            animation: spin 10s linear infinite;
            display: inline-block;
        ">⚙️</div>
        
        <div style="
            font-size: clamp(100px, 20vw, 150px);
            font-weight: 800;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
            margin-bottom: 20px;
        ">503</div>
        
        <h1 style="
            font-size: clamp(24px, 5vw, 32px);
            color: #f3f4f6;
            margin-bottom: 15px;
        ">Servicio en Mantenimiento</h1>
        
        <p style="color: #9ca3af; font-size: 16px; margin-bottom: 25px; line-height: 1.6;">
            Estamos realizando mejoras en nuestros servidores. 
            Volveremos en breve con nuevas funcionalidades.
        </p>
        
        <div style="
            background: #1f2937;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
        ">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px; color: #3b82f6;">
                <span style="font-size: 20px;">⏱️</span>
                <span style="font-weight: 500;">Tiempo estimado: 30 minutos</span>
            </div>
            
            <div style="width: 100%; height: 8px; background: #374151; border-radius: 4px; overflow: hidden;">
                <div style="width: 45%; height: 100%; background: linear-gradient(90deg, #3b82f6, #60a5fa); border-radius: 4px;"></div>
            </div>
            
            <p style="color: #9ca3af; font-size: 13px; margin-top: 15px;">
                Actualización: Optimización de base de datos
            </p>
        </div>
        
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <button onclick="window.location.reload()" style="
                padding: 12px 30px;
                background: #3b82f6;
                color: white;
                border: none;
                border-radius: 8px;
                font-weight: 500;
                cursor: pointer;
                transition: background 0.3s;
                display: inline-flex;
                align-items: center;
                gap: 8px;
            " onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='#3b82f6'">
                <span>🔄</span> Reintentar
            </button>
            
            <a href="{{ url('/') }}" style="
                padding: 12px 30px;
                background: transparent;
                color: #9ca3af;
                text-decoration: none;
                border: 1px solid #374151;
                border-radius: 8px;
                transition: all 0.3s;
            " onmouseover="this.style.background='#1f2937'; this.style.color='#e5e7eb'"
               onmouseout="this.style.background='transparent'; this.style.color='#9ca3af'">
                Volver al Inicio
            </a>
        </div>
        
        <p style="color: #4b5563; font-size: 12px; margin-top: 30px;">
            Gracias por tu comprensión
        </p>
    </div>
</div>

<style>
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    body { margin: 0; overflow: hidden; }
</style>
@endsection