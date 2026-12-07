{{-- resources/views/errors/419-simple.blade.php --}}
@extends('errors::minimal')

@section('title', '419 - Página Expirada')
@section('code', '419')
@section('message', 'La sesión ha expirado. Por favor, intenta de nuevo.')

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
            font-size: 80px;
            margin-bottom: 20px;
            animation: spin 10s linear infinite;
            display: inline-block;
        ">⏰</div>
        
        <div style="
            font-size: clamp(100px, 20vw, 150px);
            font-weight: 800;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
            margin-bottom: 20px;
        ">419</div>
        
        <h1 style="
            font-size: clamp(24px, 5vw, 32px);
            color: #f3f4f6;
            margin-bottom: 15px;
        ">Sesión Expirada</h1>
        
        <p style="color: #9ca3af; font-size: 16px; margin-bottom: 20px; line-height: 1.6;">
            Tu sesión ha expirado por seguridad. No te preocupes, solo tienes que recargar la página.
        </p>
        
        <div style="
            background: #1f2937;
            border-radius: 12px;
            padding: 20px;
            margin: 25px 0;
        ">
            <p style="color: #f59e0b; font-size: 18px; margin-bottom: 10px;">
                ⏱️ ¿Qué puedes hacer?
            </p>
            <p style="color: #d1d5db; font-size: 14px; margin-bottom: 5px;">
                • Recarga la página para continuar
            </p>
            <p style="color: #d1d5db; font-size: 14px; margin-bottom: 5px;">
                • Vuelve a iniciar sesión si es necesario
            </p>
            <p style="color: #d1d5db; font-size: 14px;">
                • Tus datos están seguros
            </p>
        </div>
        
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <a href="{{ url()->current() }}" style="
                padding: 12px 30px;
                background: #f59e0b;
                color: white;
                text-decoration: none;
                border-radius: 8px;
                font-weight: 500;
                transition: background 0.3s;
                display: inline-flex;
                align-items: center;
                gap: 8px;
            " onmouseover="this.style.background='#d97706'" onmouseout="this.style.background='#f59e0b'">
                <span>🔄</span> Recargar
            </a>
            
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
                Inicio
            </a>
        </div>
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