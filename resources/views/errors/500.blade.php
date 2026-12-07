{{-- resources/views/errors/500-simple.blade.php --}}
@extends('errors::minimal')

@section('title', '500 - Error del Servidor')
@section('code', '500')
@section('message', 'Error interno del servidor.')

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
            animation: shake 0.5s ease-in-out infinite;
        ">⚡</div>
        
        <div style="
            font-size: clamp(100px, 20vw, 150px);
            font-weight: 800;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
            margin-bottom: 20px;
        ">500</div>
        
        <h1 style="
            font-size: clamp(24px, 5vw, 32px);
            color: #f3f4f6;
            margin-bottom: 15px;
        ">Error del Servidor</h1>
        
        <p style="color: #9ca3af; font-size: 16px; margin-bottom: 25px; line-height: 1.6;">
            Lo sentimos, algo salió mal en nuestros servidores. 
            Estamos trabajando para solucionarlo lo antes posible.
        </p>
        
        <div style="
            background: #1f2937;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #ef4444;
        ">
            <p style="color: #fca5a5; font-size: 14px; margin-bottom: 5px;">
                ⚡ Nuestros técnicos han sido notificados
            </p>
            <p style="color: #9ca3af; font-size: 13px;">
                ID de error: ERR-500-{{ date('YmdHis') }}
            </p>
        </div>
        
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <button onclick="window.location.reload()" style="
                padding: 12px 30px;
                background: #ef4444;
                color: white;
                border: none;
                border-radius: 8px;
                font-weight: 500;
                cursor: pointer;
                transition: background 0.3s;
                display: inline-flex;
                align-items: center;
                gap: 8px;
            " onmouseover="this.style.background='#dc2626'" onmouseout="this.style.background='#ef4444'">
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
            Si el problema persiste, contacta al administrador
        </p>
    </div>
</div>

<style>
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    body { margin: 0; overflow: hidden; }
</style>
@endsection