<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('img/ministerio.jpeg') }}">
    <title>Inj - Gerencia de Proyectos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            
            min-height: 100vh;
            padding: 2rem;
        }
        .form-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }
        .field-horizontal {
            display: flex;
            margin-bottom: 1.5rem;
        }
        .field-label {
            flex: 0 0 120px;
            padding-right: 1rem;
            text-align: right;
            padding-top: 0.5rem;
        }
        .field-body {
            flex: 1;
        }
        @media (max-width: 768px) {
            .field-horizontal {
                flex-direction: column;
            }
            .field-label {
                text-align: left;
                padding-bottom: 0.5rem;
            }
            body {
                padding: 1rem;
            }
        }
        .input-icon {
            position: relative;
        }
        .input-icon i {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }
        .input-icon input {
            padding-left: 2.5rem;
        }
        .has-addons {
            display: flex;
        }
        .has-addons > :first-child {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
        .has-addons > :last-child {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        /* Estilos mejorados */
    .form-container {
        background: linear-gradient(135deg, #0a0e27 0%, #0f1535 100%);
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        overflow: hidden;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }
    
    /* Header con efecto neón */
    .neon-header {
        background: linear-gradient(135deg, #0a0e27 0%, #1e3a8a 100%);
        border-bottom: 2px solid #3b82f6;
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
        position: relative;
    }
    
    .neon-header::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, transparent, #3b82f6, #60a5fa, #3b82f6, transparent);
        animation: neonMove 3s linear infinite;
    }
    
    @keyframes neonMove {
        0% { background-position: -100%; }
        100% { background-position: 200%; }
    }
    
    /* Campos de entrada estilo oscuro */
    .dark-input {
        background: rgba(15, 23, 42, 0.9);
        border: 1px solid rgba(59, 130, 246, 0.3);
        color: #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .dark-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1), 0 0 0 1px #3b82f6;
        background: rgba(15, 23, 42, 1);
        outline: none;
    }
    
    .dark-input:hover {
        border-color: rgba(59, 130, 246, 0.6);
    }
    
    /* Select oscuro */
    .dark-select {
        background: rgba(15, 23, 42, 0.9);
        border: 1px solid rgba(59, 130, 246, 0.3);
        color: #e2e8f0;
    }
    
    .dark-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        outline: none;
    }
    
    /* Labels con efecto glow */
    .glow-label {
        color: #60a5fa;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
        display: block;
    }
    
    /* Iconos dentro de inputs */
    .input-icon-dark {
        position: relative;
    }
    
    .input-icon-dark i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #3b82f6;
        font-size: 0.9rem;
        z-index: 1;
    }
    
    .input-icon-dark input,
    .input-icon-dark select {
        padding-left: 2.5rem;
    }
    
    /* Grid optimizado - menos vertical */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }
    
    /* Tarjetas de sección */
    .section-card {
        background: rgba(15, 23, 42, 0.5);
        border-radius: 12px;
        padding: 1.25rem;
        margin-bottom: 1.5rem;
        border: 1px solid rgba(59, 130, 246, 0.2);
        transition: all 0.3s ease;
    }
    
    .section-card:hover {
        border-color: rgba(59, 130, 246, 0.5);
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.1);
    }
    
    .section-title {
        color: #3b82f6;
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid rgba(59, 130, 246, 0.3);
        display: inline-block;
    }
    
    /* Botones mejorados */
    .btn-primary {
        background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        border: none;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.5);
    }
    
    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }
    
    .btn-primary:hover::before {
        left: 100%;
    }
    
    /* Layout horizontal optimizado */
    .field-horizontal {
        display: flex;
        align-items: flex-start;
        margin-bottom: 1.25rem;
        gap: 1rem;
    }
    
    .field-label {
        flex: 0 0 140px;
        padding-top: 0.5rem;
    }
    
    .field-body {
        flex: 1;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .field-horizontal {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .field-label {
            flex: auto;
            padding-top: 0;
        }
        
        .form-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
    }
    
    /* File input personalizado */
    .custom-file-input {
        background: rgba(15, 23, 42, 0.9);
        border: 1px dashed rgba(59, 130, 246, 0.5);
        border-radius: 8px;
        padding: 0.75rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .custom-file-input:hover {
        border-color: #3b82f6;
        background: rgba(59, 130, 246, 0.1);
    }
    
    /* Scrollbar personalizada */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: rgba(15, 23, 42, 0.5);
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        border-radius: 10px;
    }
    </style>
</head>
<body class="bg-gray-900">
    @yield('content')
</body>
</html>