<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitar Cédula o Pasaporte</title>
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
        }
        .contenedor {
            max-width: 780px;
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
        }
        .nav a.admin-link:hover { background: #e2dccf; }
        .cuerpo { padding: 30px 32px 34px; }
        h1 {
            font-family: 'Space Grotesk', sans-serif;
            margin: 0 0 6px;
            font-size: 1.65rem;
            color: var(--bosque);
            letter-spacing: -0.02em;
        }
        .subtitulo { color: var(--texto-suave); font-size: 0.95rem; margin: 0 0 26px; }
        .seccion-titulo {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--acento);
            font-weight: 700;
            margin: 22px 0 12px;
            padding-bottom: 6px;
            border-bottom: 1px dashed var(--borde);
        }
        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        @media (max-width: 640px) { .grid-2 { grid-template-columns: 1fr; } }
        .campo { margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem; color: var(--texto); }
        input, select, textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #d5cec0;
            background: #fcfbf8;
            border-radius: 9px;
            font-size: 0.95rem;
            font-family: inherit;
            color: var(--texto);
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            background: #ffffff;
            border-color: var(--bosque);
            box-shadow: 0 0 0 3px rgba(20, 61, 50, 0.12);
        }
        .ayuda { font-size: 0.8rem; color: var(--texto-suave); margin-top: 5px; }
        .btn-enviar {
            background: var(--bosque);
            color: #fff;
            border: none;
            padding: 13px 28px;
            border-radius: 10px;
            font-size: 0.98rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            margin-top: 8px;
            box-shadow: 0 6px 16px rgba(20, 61, 50, 0.22);
            transition: background 0.15s, transform 0.15s;
        }
        .btn-enviar:hover { background: var(--bosque-medio); transform: translateY(-1px); }
        .alerta-exito {
            background: #ecfdf5;
            border: 1px solid #10b981;
            color: #065f46;
            padding: 16px 18px;
            border-radius: 10px;
            margin-bottom: 22px;
        }
        .alerta-exito code {
            font-family: 'JetBrains Mono', monospace;
            background: #d1fae5;
            padding: 2px 8px;
            border-radius: 5px;
            font-size: 0.95rem;
        }
        .alerta-error {
            background: #fef2f2;
            border: 1px solid #ef4444;
            color: #991b1b;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 0.9rem;
        }
        .alerta-error ul { margin: 6px 0 0 18px; padding: 0; }
    </style>
</head>
<body>
<div class="contenedor">
    <div class="nav">
        <div class="nav-izquierda">
            <a href="{{ route('inicio') }}">Inicio</a>
            <a href="{{ route('solicitudes.create') }}" class="activo">Nueva solicitud</a>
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

    <div class="cuerpo">
        <h1>Solicitud de Cédula de Identidad o Pasaporte</h1>
        <p class="subtitulo">Completa tus datos como persona natural. Al enviar, recibirás un código único para rastrear tu trámite.</p>

        @if (session('codigo_seguimiento'))
            <div class="alerta-exito">
                <strong>¡Solicitud registrada!</strong> Tu código de seguimiento es:
                <code>{{ session('codigo_seguimiento') }}</code>.
                Guárdalo para consultar el estado de tu trámite.
            </div>
        @endif

        @if ($errors->any())
            <div class="alerta-error">
                <strong>Revisa los siguientes campos:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('solicitudes.store') }}" method="POST">
            @csrf

            <div class="seccion-titulo">01 · Identificación del solicitante</div>
            <div class="grid-2">
                <div class="campo">
                    <label for="nombres">Nombres *</label>
                    <input type="text" id="nombres" name="nombres" value="{{ old('nombres') }}" required>
                </div>

                <div class="campo">
                    <label for="apellidos">Apellidos *</label>
                    <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos') }}" required>
                </div>
            </div>

            <div class="grid-2">
                <div class="campo">
                    <label for="nacionalidad">Nacionalidad *</label>
                    <input type="text" id="nacionalidad" name="nacionalidad" value="{{ old('nacionalidad') }}" placeholder="Ej. Venezolana" required>
                </div>

                <div class="campo">
                    <label for="fecha_nacimiento">Fecha de nacimiento *</label>
                    <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" required>
                </div>
            </div>

            <div class="seccion-titulo">02 · Detalles del trámite</div>
            <div class="grid-2">
                <div class="campo">
                    <label for="tipo_tramite">Tipo de trámite *</label>
                    <select id="tipo_tramite" name="tipo_tramite" required>
                        <option value="">Selecciona una opción</option>
                        <option value="cedula_identidad" @selected(old('tipo_tramite') === 'cedula_identidad')>Cédula de identidad</option>
                        <option value="pasaporte" @selected(old('tipo_tramite') === 'pasaporte')>Pasaporte</option>
                    </select>
                </div>

                <div class="campo">
                    <label for="motivo_tramite">Motivo del trámite *</label>
                    <select id="motivo_tramite" name="motivo_tramite" required>
                        <option value="">Selecciona un motivo</option>
                        <option value="primera_vez" @selected(old('motivo_tramite') === 'primera_vez')>Primera vez</option>
                        <option value="renovacion" @selected(old('motivo_tramite') === 'renovacion')>Renovación</option>
                        <option value="duplicado" @selected(old('motivo_tramite') === 'duplicado')>Duplicado</option>
                        <option value="deterioro" @selected(old('motivo_tramite') === 'deterioro')>Deterioro</option>
                    </select>
                </div>
            </div>

            <div class="campo">
                <label for="documento_identidad">Número de documento de identidad (opcional)</label>
                <input type="text" id="documento_identidad" name="documento_identidad" value="{{ old('documento_identidad') }}" placeholder="Ej. V12345678">
                <div class="ayuda">Obligatorio para pasaporte o cuando el motivo no sea primera vez. Se almacena cifrado.</div>
            </div>

            <div class="seccion-titulo">03 · Contacto y observaciones</div>
            <div class="grid-2">
                <div class="campo">
                    <label for="correo">Correo electrónico *</label>
                    <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required>
                </div>

                <div class="campo">
                    <label for="telefono">Teléfono *</label>
                    <input type="text" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="Ej. +58 412-0000000" required>
                </div>
            </div>

            <div class="campo">
                <label for="observaciones">Observaciones (opcional)</label>
                <textarea id="observaciones" name="observaciones" rows="3">{{ old('observaciones') }}</textarea>
            </div>

            <button type="submit" class="btn-enviar">Enviar solicitud</button>
        </form>
    </div>
</div>
</body>
</html>