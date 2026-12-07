<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - {{ $curriculum->nombre_completo }}</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo5.png') }}">
    @vite(['resources/css/app.css'])
    <style>
        :root {
            /* ===== PALETA DE COLORES BASE ===== */
            --navy: #0a2540;
            --navy-medio: #1e3a5f;
            --navy-claro: #2c5282;
            --dorado: #c9a961;
            --dorado-suave: #d4b876;
            --gris-texto: #2d3748;
            --gris-medio: #4a5568;
            --gris-suave: #718096;
            --gris-linea: #cbd5e0;
            --crema: #faf8f3;
            --fondo: #e8eaed;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            color: var(--gris-texto);
            background: var(--fondo);
            padding: 24px 16px;
            margin: 0;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }

        /* ============ TOOLBAR & THEME SELECTOR ============ */
        .toolbar {
            max-width: 900px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            background: #fff;
            padding: 16px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .theme-selector-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .theme-selector-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .theme-select {
            padding: 8px 14px;
            border-radius: 6px;
            border: 2px solid var(--navy-medio);
            background: #fff;
            color: var(--navy);
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            outline: none;
            transition: all 0.2s ease;
        }

        .theme-select:focus {
            border-color: var(--dorado);
            box-shadow: 0 0 0 3px rgba(201, 169, 97, 0.3);
        }

        .toolbar-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            font-size: 12.5px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            text-transform: uppercase;
            font-family: inherit;
        }

        .btn-print {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-medio) 100%);
            color: #fff;
            box-shadow: 0 4px 14px rgba(10, 37, 64, 0.2);
            border-left: 3px solid var(--dorado);
        }

        .btn-print:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(10, 37, 64, 0.35);
        }

        .btn-new {
            background: #fff;
            color: var(--navy);
            border: 2px solid var(--navy);
        }

        .btn-new:hover {
            background: var(--navy);
            color: #fff;
        }

        /* ============ HOJA BASE DEL CV ============ */
        .cv {
            max-width: 850px;
            margin: 0 auto;
            background: #fff;
            box-shadow: 0 12px 48px rgba(10, 37, 64, 0.18);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        /* ==========================================================================
           TEMA 1: CORPORATE PREMIUM
           ========================================================================== */
        .theme-corporate::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 8px;
            background: linear-gradient(90deg, var(--navy) 0%, var(--navy-medio) 50%, var(--dorado) 100%);
        }

        .theme-corporate .header {
            display: flex;
            align-items: center;
            gap: 28px;
            padding: 40px 48px 28px;
            background: linear-gradient(135deg, #ffffff 0%, var(--crema) 100%);
            border-bottom: 3px solid var(--navy);
            position: relative;
        }

        .theme-corporate .header::after {
            content: "";
            position: absolute;
            bottom: -3px; left: 48px;
            width: 80px; height: 3px;
            background: var(--dorado);
        }

        .theme-corporate .foto-wrapper {
            flex-shrink: 0;
            width: 130px; height: 155px;
            border: 3px solid #fff;
            outline: 2px solid var(--navy);
            outline-offset: 3px;
            box-shadow: 0 6px 24px rgba(10, 37, 64, 0.25);
            overflow: hidden;
            background: #eaeaea;
        }

        .theme-corporate .foto-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        .theme-corporate .header-info h1 { font-size: 28px; font-weight: 700; color: var(--navy); margin: 0 0 6px; text-transform: uppercase; }
        .theme-corporate .header-info .subtitulo { font-size: 12px; color: var(--dorado); font-weight: 700; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 14px; display: inline-block; padding-bottom: 4px; border-bottom: 2px solid var(--dorado); }
        .theme-corporate .contacto-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 24px; font-size: 12.5px; }
        .theme-corporate .contacto-grid b { color: var(--navy); min-width: 70px; font-size: 11px; text-transform: uppercase; }
        .theme-corporate .contacto-grid .full { grid-column: 1 / -1; }
        .theme-corporate .body-cv { padding: 32px 48px 48px; }
        .theme-corporate .section { margin-bottom: 28px; }
        .theme-corporate .section-title { font-size: 13px; font-weight: 700; color: #fff; background: linear-gradient(135deg, var(--navy) 0%, var(--navy-medio) 100%); padding: 10px 18px; margin: 0 0 18px; letter-spacing: 3px; text-transform: uppercase; display: flex; align-items: center; gap: 12px; position: relative; }
        .theme-corporate .section-title::before { content: ""; width: 4px; height: 14px; background: var(--dorado); }
        .theme-corporate .section-title::after { content: ""; position: absolute; right: 0; top: 0; bottom: 0; width: 8px; background: var(--dorado); }
        .theme-corporate .item { margin-bottom: 18px; padding-left: 18px; border-left: 3px solid var(--gris-linea); position: relative; }
        .theme-corporate .item::before { content: ""; position: absolute; left: -7px; top: 6px; width: 11px; height: 11px; background: #fff; border: 3px solid var(--dorado); border-radius: 50%; }
        .theme-corporate .item-title { font-size: 14.5px; font-weight: 700; color: var(--navy); }
        .theme-corporate .item-fecha { font-size: 11px; color: #fff; background: var(--navy); padding: 3px 12px; border-radius: 3px; border-left: 3px solid var(--dorado); }
        .theme-corporate .skills-grid { display: flex; flex-wrap: wrap; gap: 8px; }
        .theme-corporate .skill-chip { font-size: 12px; padding: 6px 14px; background: var(--navy); color: #fff; border-radius: 20px; border: 1px solid var(--dorado); }

        /* ==========================================================================
           TEMA 2: SIDEBAR MODERN
           ========================================================================== */
        .theme-sidebar {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 1000px;
        }

        .theme-sidebar .header {
            background: var(--navy);
            color: #fff;
            padding: 40px 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .theme-sidebar .foto-wrapper {
            width: 140px; height: 140px;
            border-radius: 50%;
            border: 4px solid var(--dorado);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .theme-sidebar .foto-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        .theme-sidebar .header-info h1 { font-size: 22px; color: #fff; margin: 0 0 6px; text-transform: uppercase; }
        .theme-sidebar .header-info .subtitulo { color: var(--dorado); font-size: 11px; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 24px; display: block; }
        .theme-sidebar .contacto-grid { display: flex; flex-direction: column; gap: 12px; text-align: left; font-size: 12px; width: 100%; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; }
        .theme-sidebar .contacto-grid p { margin: 0; color: #e2e8f0; word-break: break-word; }
        .theme-sidebar .contacto-grid b { display: block; color: var(--dorado); font-size: 10px; text-transform: uppercase; }
        .theme-sidebar .body-cv { padding: 40px 36px; }
        .theme-sidebar .section { margin-bottom: 28px; }
        .theme-sidebar .section-title { font-size: 15px; font-weight: 700; color: var(--navy); border-bottom: 2px solid var(--navy); padding-bottom: 6px; margin: 0 0 16px; text-transform: uppercase; letter-spacing: 1px; }
        .theme-sidebar .item { margin-bottom: 16px; }
        .theme-sidebar .item-title { font-size: 14px; font-weight: 700; color: var(--navy); }
        .theme-sidebar .item-subtitle { font-size: 12.5px; color: var(--gris-medio); font-style: italic; }
        .theme-sidebar .item-fecha { font-size: 11px; color: var(--navy-claro); font-weight: 700; }
        .theme-sidebar .skills-grid { display: flex; flex-wrap: wrap; gap: 6px; }
        .theme-sidebar .skill-chip { font-size: 11.5px; padding: 4px 10px; background: #edf2f7; color: var(--navy); border-radius: 4px; font-weight: 600; }

        /* ==========================================================================
           TEMA 3: MINIMALIST EXECUTIVE
           ========================================================================== */
        .theme-minimalist { padding: 48px; }
        .theme-minimalist .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #1a202c; padding-bottom: 24px; margin-bottom: 32px; }
        .theme-minimalist .foto-wrapper { width: 100px; height: 100px; border-radius: 50%; overflow: hidden; border: 1px solid var(--gris-linea); }
        .theme-minimalist .foto-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        .theme-minimalist .header-info h1 { font-size: 32px; font-weight: 300; color: #1a202c; letter-spacing: -0.5px; margin: 0; }
        .theme-minimalist .header-info .subtitulo { font-size: 12px; color: var(--gris-suave); letter-spacing: 3px; text-transform: uppercase; margin-top: 4px; display: block; }
        .theme-minimalist .contacto-grid { display: flex; flex-wrap: wrap; gap: 12px 24px; font-size: 12px; margin-top: 14px; color: var(--gris-medio); }
        .theme-minimalist .contacto-grid b { display: none; }
        .theme-minimalist .section { margin-bottom: 32px; }
        .theme-minimalist .section-title { font-size: 12px; font-weight: 800; color: #a0aec0; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 16px; }
        .theme-minimalist .item { margin-bottom: 20px; }
        .theme-minimalist .item-title { font-size: 15px; font-weight: 700; color: #2d3748; }
        .theme-minimalist .item-subtitle { font-size: 13px; color: var(--gris-medio); }
        .theme-minimalist .item-fecha { font-size: 12px; color: #718096; float: right; font-weight: 500; }
        .theme-minimalist .skills-grid { display: flex; flex-wrap: wrap; gap: 12px; }
        .theme-minimalist .skill-chip { font-size: 12px; color: #2d3748; background: none; border-bottom: 1px solid var(--gris-linea); padding: 2px 0; border-radius: 0; }

        /* ==========================================================================
           TEMA 4: CREATIVE TECH
           ========================================================================== */
        .theme-creative { border-top: 10px solid #3182ce; }
        .theme-creative .header { padding: 40px 40px 20px; background: #f7fafc; border-bottom: 1px solid #e2e8f0; display: flex; gap: 24px; align-items: center; }
        .theme-creative .foto-wrapper { width: 110px; height: 110px; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(49,130,206,0.2); }
        .theme-creative .foto-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        .theme-creative .header-info h1 { font-size: 28px; color: #2b6cb0; font-weight: 800; margin: 0; }
        .theme-creative .header-info .subtitulo { font-size: 13px; color: #4a5568; font-weight: 600; text-transform: uppercase; margin-bottom: 12px; display: block; }
        .theme-creative .contacto-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 6px; font-size: 12px; background: #fff; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0; }
        .theme-creative .body-cv { padding: 32px 40px; }
        .theme-creative .section { margin-bottom: 28px; }
        .theme-creative .section-title { font-size: 14px; font-weight: 700; color: #2b6cb0; background: #ebf8ff; padding: 8px 14px; border-radius: 6px; margin-bottom: 16px; text-transform: uppercase; }
        .theme-creative .item { margin-bottom: 18px; padding-left: 14px; border-left: 2px solid #63b3ed; }
        .theme-creative .item-title { font-size: 15px; font-weight: 700; color: #2d3748; }
        .theme-creative .item-fecha { font-size: 11px; background: #3182ce; color: #fff; padding: 2px 8px; border-radius: 12px; float: right; }
        .theme-creative .skills-grid { display: flex; flex-wrap: wrap; gap: 8px; }
        .theme-creative .skill-chip { font-size: 12px; background: #ebf8ff; color: #2b6cb0; padding: 6px 14px; border-radius: 20px; font-weight: 600; }

        /* ==========================================================================
           TEMA 5: TIMELINE PROFESSIONAL (Línea de Tiempo Vertical)
           ========================================================================== */
        .theme-timeline {
            border-top: 6px solid var(--dorado);
        }

        .theme-timeline .header {
            display: flex;
            align-items: center;
            gap: 32px;
            padding: 44px 48px 32px;
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-medio) 100%);
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .theme-timeline .header::before {
            content: "";
            position: absolute;
            top: -50%; right: -10%;
            width: 320px; height: 320px;
            background: radial-gradient(circle, rgba(201,169,97,0.15) 0%, transparent 70%);
            border-radius: 50%;
        }

        .theme-timeline .foto-wrapper {
            flex-shrink: 0;
            width: 140px; height: 140px;
            border-radius: 50%;
            border: 4px solid var(--dorado);
            padding: 4px;
            background: var(--navy);
            box-shadow: 0 0 0 8px rgba(201,169,97,0.15), 0 10px 30px rgba(0,0,0,0.3);
            overflow: hidden;
            z-index: 1;
        }

        .theme-timeline .foto-wrapper img {
            width: 100%; height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .theme-timeline .header-info { z-index: 1; flex: 1; }

        .theme-timeline .header-info h1 {
            font-size: 30px;
            font-weight: 800;
            color: #fff;
            margin: 0 0 6px;
            letter-spacing: 0.5px;
        }

        .theme-timeline .header-info .subtitulo {
            display: inline-block;
            font-size: 11px;
            color: var(--dorado);
            font-weight: 700;
            letter-spacing: 4px;
            text-transform: uppercase;
            padding: 4px 12px;
            background: rgba(201,169,97,0.12);
            border: 1px solid var(--dorado);
            border-radius: 3px;
            margin-bottom: 16px;
        }

        .theme-timeline .contacto-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 20px;
            font-size: 12.5px;
            color: #e2e8f0;
        }

        .theme-timeline .contacto-grid p { margin: 0; }
        .theme-timeline .contacto-grid b {
            color: var(--dorado);
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-right: 6px;
        }
        .theme-timeline .contacto-grid .full { grid-column: 1 / -1; }

        .theme-timeline .body-cv {
            padding: 40px 48px 48px;
            background: var(--crema);
        }

        .theme-timeline .section { margin-bottom: 32px; }

        .theme-timeline .section-title {
            font-size: 14px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin: 0 0 24px;
            padding-left: 18px;
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .theme-timeline .section-title::before {
            content: "";
            position: absolute;
            left: 0; top: 50%;
            transform: translateY(-50%);
            width: 5px; height: 22px;
            background: var(--dorado);
            border-radius: 3px;
        }

        .theme-timeline .section-title::after {
            content: "";
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, var(--gris-linea) 0%, transparent 100%);
        }

        .theme-timeline .timeline-list {
            position: relative;
            padding-left: 32px;
        }

        .theme-timeline .timeline-list::before {
            content: "";
            position: absolute;
            left: 8px; top: 8px; bottom: 8px;
            width: 2px;
            background: linear-gradient(180deg, var(--dorado) 0%, var(--navy-claro) 100%);
            border-radius: 2px;
        }

        .theme-timeline .item {
            position: relative;
            margin-bottom: 24px;
            padding: 16px 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(10,37,64,0.06);
            transition: all 0.25s ease;
            border-left: none;
        }

        .theme-timeline .item:hover {
            transform: translateX(4px);
            box-shadow: 0 6px 18px rgba(10,37,64,0.12);
        }

        .theme-timeline .item::before {
            content: "";
            position: absolute;
            left: -31px; top: 20px;
            width: 14px; height: 14px;
            background: #fff;
            border: 3px solid var(--dorado);
            border-radius: 50%;
            box-shadow: 0 0 0 3px var(--crema);
            z-index: 1;
        }

        .theme-timeline .item::after {
            content: "";
            position: absolute;
            left: -24px; top: 26px;
            width: 20px; height: 1px;
            background: var(--dorado);
            opacity: 0.5;
        }

        .theme-timeline .item-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 4px;
        }

        .theme-timeline .item-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--navy);
        }

        .theme-timeline .item-subtitle {
            font-size: 12.5px;
            color: var(--gris-medio);
            font-weight: 600;
            margin: 0 0 8px;
            font-style: normal;
        }

        .theme-timeline .item-fecha {
            font-size: 11px;
            font-weight: 700;
            color: var(--navy);
            background: rgba(201,169,97,0.15);
            border: 1px solid var(--dorado);
            padding: 3px 10px;
            border-radius: 12px;
            white-space: nowrap;
        }

        .theme-timeline .item ul {
            margin: 8px 0 0;
            padding-left: 18px;
            font-size: 13px;
            color: var(--gris-texto);
        }

        .theme-timeline .item ul li { margin-bottom: 3px; }

        .theme-timeline .skills-grid { display: flex; flex-wrap: wrap; gap: 8px; }

        .theme-timeline .skill-chip {
            font-size: 12px;
            padding: 6px 14px;
            background: #fff;
            color: var(--navy);
            border: 1.5px solid var(--navy-claro);
            border-radius: 20px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .theme-timeline .skill-chip:hover {
            background: var(--navy);
            color: #fff;
            border-color: var(--navy);
        }

        .theme-timeline .cursos-list li {
            background: #fff;
            border-left-color: var(--dorado);
        }

        /* ==========================================================================
           TEMA 6: EXECUTIVE DARK (Modo Oscuro Elegante)
           ========================================================================== */
        .theme-executive-dark {
            background: #0f172a;
            color: #e2e8f0;
        }

        .theme-executive-dark .header {
            display: flex;
            align-items: center;
            gap: 32px;
            padding: 48px;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-bottom: 1px solid rgba(201,169,97,0.3);
            position: relative;
        }

        .theme-executive-dark .header::after {
            content: "";
            position: absolute;
            bottom: -1px; left: 48px;
            width: 100px; height: 3px;
            background: var(--dorado);
        }

        .theme-executive-dark .foto-wrapper {
            flex-shrink: 0;
            width: 130px; height: 160px;
            border: 2px solid var(--dorado);
            box-shadow: 0 0 30px rgba(201,169,97,0.25);
            overflow: hidden;
            background: #1e293b;
        }

        .theme-executive-dark .foto-wrapper img {
            width: 100%; height: 100%;
            object-fit: cover;
            filter: grayscale(0.15) contrast(1.05);
        }

        .theme-executive-dark .header-info h1 {
            font-size: 30px;
            font-weight: 700;
            color: #f8fafc;
            margin: 0 0 8px;
            letter-spacing: 0.5px;
        }

        .theme-executive-dark .header-info .subtitulo {
            display: inline-block;
            font-size: 11px;
            color: var(--dorado);
            font-weight: 700;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 18px;
            padding-bottom: 6px;
            border-bottom: 1px solid var(--dorado);
        }

        .theme-executive-dark .contacto-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 24px;
            font-size: 12.5px;
            color: #cbd5e0;
        }

        .theme-executive-dark .contacto-grid p { margin: 0; }
        .theme-executive-dark .contacto-grid b {
            color: var(--dorado);
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-right: 6px;
        }
        .theme-executive-dark .contacto-grid .full { grid-column: 1 / -1; }

        .theme-executive-dark .body-cv {
            padding: 40px 48px 48px;
            background: #0f172a;
        }

        .theme-executive-dark .section { margin-bottom: 32px; }

        .theme-executive-dark .section-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--dorado);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin: 0 0 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(201,169,97,0.3);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .theme-executive-dark .section-title::before {
            content: "◆";
            color: var(--dorado);
            font-size: 10px;
        }

        .theme-executive-dark .item {
            margin-bottom: 20px;
            padding-left: 18px;
            border-left: 2px solid rgba(201,169,97,0.3);
            position: relative;
        }

        .theme-executive-dark .item::before {
            content: "";
            position: absolute;
            left: -5px; top: 4px;
            width: 8px; height: 8px;
            background: var(--dorado);
            border-radius: 50%;
        }

        .theme-executive-dark .item-title {
            font-size: 15px;
            font-weight: 700;
            color: #f8fafc;
        }

        .theme-executive-dark .item-subtitle {
            font-size: 12.5px;
            color: #94a3b8;
            font-style: italic;
            margin: 2px 0 6px;
        }

        .theme-executive-dark .item-fecha {
            font-size: 11px;
            color: var(--dorado);
            background: rgba(201,169,97,0.1);
            border: 1px solid rgba(201,169,97,0.3);
            padding: 3px 10px;
            border-radius: 3px;
            font-weight: 600;
            white-space: nowrap;
        }

        .theme-executive-dark .item ul {
            color: #cbd5e0;
            font-size: 13px;
            padding-left: 18px;
            margin: 8px 0 0;
        }

        .theme-executive-dark .perfil {
            color: #cbd5e0;
            font-size: 13.5px;
        }

        .theme-executive-dark .skills-grid { display: flex; flex-wrap: wrap; gap: 8px; }

        .theme-executive-dark .skill-chip {
            font-size: 12px;
            padding: 6px 14px;
            background: rgba(201,169,97,0.08);
            color: var(--dorado);
            border: 1px solid rgba(201,169,97,0.4);
            border-radius: 4px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.2s ease;
        }

        .theme-executive-dark .skill-chip:hover {
            background: var(--dorado);
            color: #0f172a;
        }

        .theme-executive-dark .cursos-list li {
            background: rgba(201,169,97,0.05);
            border-left-color: var(--dorado);
            color: #cbd5e0;
        }

        .theme-executive-dark .curso-nombre { color: #f8fafc; }
        .theme-executive-dark .curso-meta { color: #94a3b8; }

        /* ==========================================================================
           TEMA 7: MODERN SPLIT (Split con Foto Protagonista)
           ========================================================================== */
        .theme-modern-split {
            display: grid;
            grid-template-columns: 320px 1fr;
            min-height: 1000px;
        }

        .theme-modern-split .header {
            background: linear-gradient(160deg, #1a202c 0%, #2d3748 100%);
            color: #fff;
            padding: 48px 28px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .theme-modern-split .header::before {
            content: "";
            position: absolute;
            top: -80px; right: -80px;
            width: 200px; height: 200px;
            background: linear-gradient(135deg, #e53e3e 0%, #ed8936 100%);
            border-radius: 50%;
            opacity: 0.15;
        }

        .theme-modern-split .header::after {
            content: "";
            position: absolute;
            bottom: -60px; left: -60px;
            width: 160px; height: 160px;
            background: linear-gradient(135deg, #3182ce 0%, #805ad5 100%);
            border-radius: 50%;
            opacity: 0.15;
        }

        .theme-modern-split .foto-wrapper {
            width: 160px; height: 160px;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid #fff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            margin-bottom: 24px;
            position: relative;
            z-index: 1;
        }

        .theme-modern-split .foto-wrapper img {
            width: 100%; height: 100%;
            object-fit: cover;
        }

        .theme-modern-split .header-info {
            position: relative;
            z-index: 1;
            width: 100%;
        }

        .theme-modern-split .header-info h1 {
            font-size: 22px;
            font-weight: 800;
            color: #fff;
            margin: 0 0 8px;
            line-height: 1.2;
        }

        .theme-modern-split .header-info .subtitulo {
            display: inline-block;
            font-size: 11px;
            color: #fff;
            background: linear-gradient(135deg, #e53e3e 0%, #ed8936 100%);
            padding: 5px 14px;
            border-radius: 20px;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 24px;
        }

        .theme-modern-split .contacto-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
            text-align: left;
            font-size: 12px;
            width: 100%;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.15);
        }

        .theme-modern-split .contacto-grid p {
            margin: 0;
            color: #e2e8f0;
            word-break: break-word;
        }

        .theme-modern-split .contacto-grid b {
            display: block;
            color: #ed8936;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 2px;
        }

        .theme-modern-split .body-cv {
            padding: 48px 40px;
            background: #fff;
        }

        .theme-modern-split .section { margin-bottom: 32px; }

        .theme-modern-split .section-title {
            font-size: 16px;
            font-weight: 800;
            color: #1a202c;
            margin: 0 0 20px;
            padding-bottom: 10px;
            position: relative;
            display: inline-block;
        }

        .theme-modern-split .section-title::after {
            content: "";
            position: absolute;
            bottom: 0; left: 0;
            width: 40px; height: 3px;
            background: linear-gradient(90deg, #e53e3e 0%, #ed8936 100%);
            border-radius: 3px;
        }

        .theme-modern-split .item {
            margin-bottom: 20px;
            padding: 16px 18px;
            background: #f7fafc;
            border-radius: 8px;
            border-left: 3px solid transparent;
            transition: all 0.2s ease;
        }

        .theme-modern-split .item:hover {
            border-left-color: #e53e3e;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }

        .theme-modern-split .item-title {
            font-size: 15px;
            font-weight: 700;
            color: #1a202c;
        }

        .theme-modern-split .item-subtitle {
            font-size: 12.5px;
            color: #4a5568;
            font-weight: 600;
            margin: 2px 0 6px;
        }

        .theme-modern-split .item-fecha {
            font-size: 11px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #e53e3e 0%, #ed8936 100%);
            padding: 3px 10px;
            border-radius: 12px;
            white-space: nowrap;
        }

        .theme-modern-split .skills-grid { display: flex; flex-wrap: wrap; gap: 8px; }

        .theme-modern-split .skill-chip {
            font-size: 12px;
            padding: 6px 14px;
            background: #fff;
            color: #1a202c;
            border: 1.5px solid #e2e8f0;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .theme-modern-split .skill-chip:hover {
            border-color: #e53e3e;
            color: #e53e3e;
        }

        .theme-modern-split .cursos-list li {
            background: #f7fafc;
            border-left-color: #ed8936;
        }

        /* Estilos genéricos reutilizados */
        .perfil { font-size: 13.5px; text-align: justify; color: var(--gris-texto); line-height: 1.75; margin: 0; }
        .item-header { display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 8px; margin-bottom: 3px; }
        .cursos-list { list-style: none; padding: 0; margin: 0; display: grid; gap: 8px; }
        .cursos-list li { font-size: 13px; padding: 8px 12px; background: #f8fafc; border-left: 3px solid var(--navy-claro); display: flex; justify-content: space-between; flex-wrap: wrap; }
        .curso-nombre { font-weight: 600; color: var(--navy); }
        .curso-meta { font-size: 11.5px; color: var(--gris-suave); font-style: italic; }

        /* ============ MARCA DE AGUA ============ */
        .marca-agua {
            position: absolute;
            bottom: 12px;
            right: 20px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(10, 37, 64, 0.35);
            pointer-events: none;
            user-select: none;
            z-index: 10;
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            transition: color 0.3s ease;
        }

        .theme-executive-dark .marca-agua {
            color: rgba(201, 169, 97, 0.45);
        }

        .theme-modern-split .marca-agua {
            color: rgba(10, 37, 64, 0.35);
        }

        .theme-sidebar .marca-agua {
            color: rgba(10, 37, 64, 0.35);
        }

        .theme-creative .marca-agua {
            color: rgba(49, 130, 206, 0.35);
        }

        .theme-minimalist .marca-agua {
            color: rgba(160, 174, 192, 0.5);
        }

        .theme-timeline .marca-agua {
            color: rgba(10, 37, 64, 0.35);
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 768px) {
            .toolbar { flex-direction: column; align-items: stretch; }
            .toolbar-actions { flex-direction: column; }
            .theme-sidebar { grid-template-columns: 1fr; }
            .theme-minimalist { padding: 24px; }
            .theme-minimalist .header { flex-direction: column; text-align: center; gap: 16px; }
            .theme-minimalist .item-fecha { float: none; display: block; margin-top: 4px; }
            .theme-creative .header { flex-direction: column; text-align: center; }
            .theme-creative .contacto-grid { grid-template-columns: 1fr; }
            .theme-timeline .header,
            .theme-executive-dark .header {
                flex-direction: column;
                text-align: center;
                padding: 32px 24px;
            }
            .theme-timeline .contacto-grid,
            .theme-executive-dark .contacto-grid {
                grid-template-columns: 1fr;
                text-align: left;
            }
            .theme-timeline .body-cv,
            .theme-executive-dark .body-cv {
                padding: 28px 20px;
            }
            .theme-modern-split {
                grid-template-columns: 1fr;
            }
            .theme-modern-split .body-cv {
                padding: 32px 24px;
            }
        }

        /* ============ IMPRESIÓN ============ */
        @media print {
            @page { size: A4; margin: 10mm; }
            body { background: #fff; padding: 0; font-size: 12px; }
            .no-print { display: none !important; }
            .cv { max-width: 100%; box-shadow: none; margin: 0; }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .marca-agua {
                position: absolute;
                bottom: 10px;
                right: 20px;
                font-size: 9px;
                color: rgba(10, 37, 64, 0.4) !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .theme-executive-dark .marca-agua {
                color: rgba(201, 169, 97, 0.5) !important;
            }
        }
    </style>
</head>
<body>

{{-- ============ BARRA DE HERRAMIENTAS Y SELECTOR (NO IMPRIMIBLE) ============ --}}
<div class="toolbar no-print">
    <div class="theme-selector-wrapper">
        <label for="themeSelect" class="theme-selector-label">🎨 Estilo de CV:</label>
        <select id="themeSelect" class="theme-select" onchange="changeCvTheme(this.value)">
            <option value="theme-corporate">🏢 Corporativo Premium</option>
            <option value="theme-sidebar">📊 Sidebar Moderno</option>
            <option value="theme-minimalist">✨ Minimalista Ejecutivo</option>
            <option value="theme-creative">🚀 Creativo Tech</option>
            <option value="theme-timeline">📅 Línea de Tiempo</option>
            <option value="theme-executive-dark">🌙 Ejecutivo Dark</option>
            <option value="theme-modern-split">🎨 Modern Split</option>
        </select>
    </div>

    <div class="toolbar-actions">
        <button onclick="window.print()" class="btn btn-print">
            🖨️ Imprimir / Guardar PDF
        </button>
        <a href="{{ route('curriculum.index') }}" class="btn btn-new">
            + Nuevo CV
        </a>
    </div>
</div>

{{-- ============ HOJA DEL CV ============ --}}
<div id="cv-container" class="cv theme-corporate">

    {{-- ===== ENCABEZADO ===== --}}
    <header class="header">
        <div class="foto-wrapper">
            @if($curriculum->foto)
                <img src="{{ asset('storage/'.$curriculum->foto) }}" alt="Foto de {{ $curriculum->nombre_completo }}">
            @else
                <div class="foto-placeholder" style="text-align:center; padding: 20px; font-size: 11px; color: #a0aec0;">FOTO<br>CARNET</div>
            @endif
        </div>

        <div class="header-info">
            <h1>{{ $curriculum->nombre_completo }}</h1>
            <span class="subtitulo">Curriculum Vitae</span>

            <div class="contacto-grid">
                <p><b>C.I.:</b> <span>{{ $curriculum->cedula }}</span></p>
                <p><b>Edad:</b> <span>{{ $curriculum->edad }} años</span></p>
                <p><b>Teléfono:</b> <span>{{ $curriculum->telefono }}</span></p>
                <p><b>Correo:</b> <span>{{ $curriculum->correo }}</span></p>
                <p class="full"><b>Ubicación:</b> <span>{{ $curriculum->ubicacion }}</span></p>
                @if($curriculum->redes)
                    <p class="full"><b>Redes:</b> <span>{{ $curriculum->redes }}</span></p>
                @endif
            </div>
        </div>
    </header>

    {{-- ===== CUERPO ===== --}}
    <main class="body-cv">

        {{-- PERFIL PROFESIONAL --}}
        @if($curriculum->perfil_profesional)
            <section class="section">
                <h2 class="section-title">Perfil Profesional</h2>
                <p class="perfil">{{ $curriculum->perfil_profesional }}</p>
            </section>
        @endif

        {{-- EXPERIENCIA LABORAL --}}
        @if(!empty($curriculum->experiencia_laboral))
            <section class="section">
                <h2 class="section-title">Experiencia Laboral</h2>
                <div class="timeline-list">
                    @foreach($curriculum->experiencia_laboral as $exp)
                        <div class="item">
                            <div class="item-header">
                                <h3 class="item-title">{{ $exp['cargo'] }}</h3>
                                @if(!empty($exp['fecha']) || !empty($exp['actual']))
                                    <span class="item-fecha">
                                        {{ $exp['fecha'] ?? '' }}
                                        @if(!empty($exp['actual']))
                                            @if(!empty($exp['fecha'])) · @endif Actual
                                        @endif
                                    </span>
                                @endif
                            </div>

                            @if(!empty($exp['empresa']))
                                <p class="item-subtitle">{{ $exp['empresa'] }}</p>
                            @endif

                            @if(!empty($exp['tareas']))
                                <ul>
                                    @foreach($exp['tareas'] as $tarea)
                                        <li>{{ $tarea }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- EDUCACIÓN --}}
        @if(!empty($curriculum->educacion))
            <section class="section">
                <h2 class="section-title">Formación Académica</h2>
                <div class="timeline-list">
                    @foreach($curriculum->educacion as $edu)
                        <div class="item">
                            <div class="item-header">
                                <h3 class="item-title">{{ $edu['titulo'] }}</h3>
                                @if(!empty($edu['anio']))
                                    <span class="item-fecha">{{ $edu['anio'] }}</span>
                                @endif
                            </div>

                            @if(!empty($edu['instituto']))
                                <p class="item-subtitle">
                                    {{ $edu['instituto'] }}
                                    @if(!empty($edu['estado']))
                                        · {{ $edu['estado'] }}
                                    @endif
                                </p>
                            @elseif(!empty($edu['estado']))
                                <p class="item-subtitle">{{ $edu['estado'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- CURSOS --}}
        @if(!empty($curriculum->cursos))
            <section class="section">
                <h2 class="section-title">Cursos y Capacitaciones</h2>

                <ul class="cursos-list">
                    @foreach($curriculum->cursos as $c)
                        <li>
                            <span class="curso-nombre">{{ $c['nombre'] }}</span>
                            <span class="curso-meta">
                                {{ $c['institucion'] }}@if(!empty($c['anio'])) · {{ $c['anio'] }}@endif
                            </span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        {{-- HABILIDADES --}}
        @if(!empty($curriculum->habilidades))
            <section class="section">
                <h2 class="section-title">Conocimientos y Habilidades</h2>

                <div class="skills-grid">
                    @foreach($curriculum->habilidades as $h)
                        <span class="skill-chip">{{ $h }}</span>
                    @endforeach
                </div>
            </section>
        @endif

    </main>

    {{-- ===== MARCA DE AGUA (Minjuventud - GMVJ) ===== --}}
    <div class="marca-agua">Minjuventud - GMVJ</div>

</div>

{{-- LÓGICA JAVASCRIPT PARA EL CAMBIO DINÁMICO Y PERSISTENCIA --}}
<script>
    function changeCvTheme(themeClass) {
        const container = document.getElementById('cv-container');

        // Remover clases de temas anteriores
        container.className = 'cv ' + themeClass;

        // Guardar la preferencia en localStorage
        localStorage.setItem('selected_cv_theme', themeClass);
    }

    // Al cargar la página, recuperar la preferencia guardada si existe
    document.addEventListener('DOMContentLoaded', function() {
        const savedTheme = localStorage.getItem('selected_cv_theme');
        if (savedTheme) {
            const select = document.getElementById('themeSelect');
            select.value = savedTheme;
            changeCvTheme(savedTheme);
        }
    });
</script>

</body>
</html>