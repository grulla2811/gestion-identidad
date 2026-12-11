<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Identificación Ciudadana</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Outfit:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-arena: #f4f1ea;
            --superficie: #ffffff;
            --borde: #e4ded2;
            --bosque: #143d32;
            --bosque-medio: #1e5647;
            --acento: #c26d2d;
            --acento-hover: #a85a20;
            --texto: #1c2421;
            --texto-suave: #5c6863;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at top right, #ebe5d8 0%, var(--bg-arena) 55%);
            color: var(--texto);
            margin: 0;
            padding: 28px 18px;
            min-height: 100vh;
        }
        .contenedor {
            max-width: 860px;
            margin: 0 auto;
            background: var(--superficie);
            border: 1px solid var(--borde);
            border-radius: 18px;
            box-shadow: 0 14px 36px rgba(20, 61, 50, 0.08);
            overflow: hidden;
        }
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 18px 30px;
            background: #faf8f4;
            border-bottom: 1px solid var(--borde);
        }
        .nav-izquierda { display: flex; align-items: center; gap: 22px; flex-wrap: wrap; }
        .nav a {
            color: var(--texto-suave);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.94rem;
            padding: 6px 2px;
            border-bottom: 2px solid transparent;
            transition: color 0.15s, border-color 0.15s;
        }
        .nav a:hover, .nav a.activo {
            color: var(--bosque);
            border-bottom-color: var(--acento);
        }
        .nav a.admin-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--bosque);
            background: #ede9df;
            padding: 8px;
            border-radius: 10px;
            border-bottom: none;
            transition: background 0.15s, transform 0.15s;
        }
        .nav a.admin-link:hover {
            background: #e2dccf;
            transform: translateY(-1px);
        }
        .hero {
            background: linear-gradient(135deg, var(--bosque) 0%, var(--bosque-medio) 100%);
            color: #ffffff;
            padding: 46px 34px;
            text-align: center;
        }
        .etiqueta-portal {
            display: inline-block;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: #f6e7d8;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.76rem;
            padding: 5px 14px;
            border-radius: 999px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 16px;
        }
        h1 {
            font-family: 'Space Grotesk', sans-serif;
            margin: 0 0 14px;
            font-size: 2.15rem;
            line-height: 1.18;
            letter-spacing: -0.02em;
        }
        .descripcion {
            color: #d6e4df;
            font-size: 1.04rem;
            line-height: 1.65;
            max-width: 600px;
            margin: 0 auto 30px;
        }
        .acciones {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }
        .btn-principal {
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
            text-decoration: none;
            padding: 13px 26px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.98rem;
            border: 1px solid rgba(255, 255, 255, 0.28);
            transition: background 0.18s, border-color 0.18s, box-shadow 0.18s, transform 0.18s;
        }
        .btn-principal:hover {
            background: var(--acento);
            border-color: var(--acento);
            box-shadow: 0 6px 18px rgba(194, 109, 45, 0.4);
            transform: translateY(-1px);
        }
        .btn-secundario {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            text-decoration: none;
            padding: 13px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.98rem;
            border: 1px solid rgba(255, 255, 255, 0.22);
            transition: background 0.18s, border-color 0.18s, box-shadow 0.18s, transform 0.18s;
        }
        .btn-secundario:hover {
            background: var(--acento);
            border-color: var(--acento);
            box-shadow: 0 6px 18px rgba(194, 109, 45, 0.4);
            transform: translateY(-1px);
        }
        .contenido-inferior { padding: 30px 32px 34px; }
        .tarjetas {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }
        @media (max-width: 640px) {
            .tarjetas { grid-template-columns: 1fr; }
            h1 { font-size: 1.7rem; }
        }
        .tarjeta {
            background: #faf8f4;
            border: 1px solid var(--borde);
            border-left: 4px solid var(--bosque);
            border-radius: 12px;
            padding: 20px;
        }
        .tarjeta.acento { border-left-color: var(--acento); }
        .paso-num {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--acento);
            margin-bottom: 6px;
            display: block;
        }
        .tarjeta h2 {
            font-family: 'Space Grotesk', sans-serif;
            margin: 0 0 8px;
            font-size: 1.12rem;
            color: var(--bosque);
        }
        .tarjeta p {
            margin: 0;
            font-size: 0.92rem;
            color: var(--texto-suave);
            line-height: 1.55;
        }
    </style>
</head>
<body>
<div class="contenedor">
    <div class="nav">
        <div class="nav-izquierda">
            <a href="{{ route('inicio') }}" class="activo">Inicio</a>
            <a href="{{ route('solicitudes.create') }}">Nueva solicitud</a>
            <a href="{{ route('solicitudes.consultar') }}">Consultar estado</a>
        </div>
        @auth
            <a href="{{ route('admin.dashboard') }}" class="admin-link" title="Ir al panel admin" aria-label="Ir al panel admin">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </a>
        @else
            <a href="{{ route('login') }}" class="admin-link" title="Acceso administrativo" aria-label="Acceso administrativo">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </a>
        @endauth
    </div>

    <div class="hero">
        <span class="etiqueta-portal">Sistema Oficial de Identificación</span>
        <h1>Portal de Gestión de Identidad</h1>
        <p class="descripcion">
            Tramita tu <strong>Cédula de Identidad</strong> o <strong>Pasaporte</strong> de manera digital, segura y sin intermediarios, y verifica el avance de tu solicitud en cualquier momento.
        </p>

        <div class="acciones">
            <a href="{{ route('solicitudes.create') }}" class="btn-principal">Solicitar Cédula o Pasaporte</a>
            <a href="{{ route('solicitudes.consultar') }}" class="btn-secundario">Consultar mi trámite</a>
        </div>
    </div>

    <div class="contenido-inferior">
        <div class="tarjetas">
            <div class="tarjeta">
                <span class="paso-num">PASO 01</span>
                <h2>Registra tu solicitud</h2>
                <p>Completa el formulario con tus datos personales y elige el tipo y motivo del trámite: primera vez, renovación, duplicado o deterioro.</p>
            </div>
            <div class="tarjeta acento">
                <span class="paso-num">PASO 02</span>
                <h2>Rastrea con tu código</h2>
                <p>Al enviar recibirás un identificador único para consultar en línea cuando tu expediente pase a revisión o sea aprobado.</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>