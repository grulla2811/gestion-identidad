<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Estado de Trámite</title>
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
            min-height: 100vh;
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
            transition: background 0.15s, transform 0.15s;
        }
        .nav a.admin-link:hover {
            background: #e2dccf;
            transform: translateY(-1px);
        }
        .cuerpo { padding: 30px 32px 34px; }
        h1 {
            font-family: 'Space Grotesk', sans-serif;
            margin: 0 0 6px;
            font-size: 1.65rem;
            color: var(--bosque);
            letter-spacing: -0.02em;
        }
        .subtitulo { color: var(--texto-suave); font-size: 0.95rem; margin: 0 0 24px; }
        .buscador {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }
        @media (max-width: 560px) {
            .buscador { flex-direction: column; }
        }
        .buscador input {
            flex: 1;
            padding: 12px 14px;
            border: 1px solid #d5cec0;
            background: #fcfbf8;
            border-radius: 10px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.95rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--texto);
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        }
        .buscador input:focus {
            outline: none;
            background: #ffffff;
            border-color: var(--bosque);
            box-shadow: 0 0 0 3px rgba(20, 61, 50, 0.12);
        }
        .btn-buscar {
            background: var(--bosque);
            color: #ffffff;
            border: none;
            padding: 12px 26px;
            border-radius: 10px;
            font-size: 0.96rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(20, 61, 50, 0.2);
            transition: background 0.15s, transform 0.15s;
        }
        .btn-buscar:hover {
            background: var(--bosque-medio);
            transform: translateY(-1px);
        }
        .alerta-vacia {
            background: #fef6ee;
            border: 1px solid #f0cba8;
            color: #8c4816;
            padding: 15px 18px;
            border-radius: 10px;
            font-size: 0.93rem;
        }
        .alerta-error {
            background: #fef2f2;
            border: 1px solid #ef4444;
            color: #991b1b;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 0.9rem;
        }
        .resultado-card {
            background: #faf8f4;
            border: 1px solid var(--borde);
            border-left: 4px solid var(--bosque);
            border-radius: 12px;
            padding: 22px 24px;
        }
        .resultado-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px dashed var(--borde);
        }
        .codigo-tag {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            font-size: 1rem;
            color: var(--bosque);
        }
        .estado-pill {
            display: inline-block;
            padding: 5px 13px;
            border-radius: 999px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .estado-pendiente { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
        .estado-en_revision { background: #e0f2fe; color: #075985; border: 1px solid #7dd3fc; }
        .estado-aprobada { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
        .estado-rechazada { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .datos-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px 20px;
        }
        @media (max-width: 560px) { .datos-grid { grid-template-columns: 1fr; } }
        .dato-item span {
            display: block;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--texto-suave);
            margin-bottom: 3px;
        }
        .dato-item strong {
            font-size: 0.96rem;
            color: var(--texto);
        }
        .comentario-admin {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px dashed var(--borde);
            font-size: 0.92rem;
            color: var(--texto);
        }
    </style>
</head>
<body>
<div class="contenedor">
    <div class="nav">
        <div class="nav-izquierda">
            <a href="{{ route('inicio') }}">Inicio</a>
            <a href="{{ route('solicitudes.create') }}">Nueva solicitud</a>
            <a href="{{ route('solicitudes.consultar') }}" class="activo">Consultar estado</a>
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
        <h1>Consultar Estado de Trámite</h1>
        <p class="subtitulo">Ingresa el código único asignado al registrar tu solicitud para verificar su avance.</p>

        <form action="{{ route('solicitudes.consultar') }}" method="GET" class="buscador">
            <input
                type="text"
                name="codigo"
                value="{{ old('codigo', request('codigo')) }}"
                placeholder="EJ. PAS-2026-A1B2C3 O CED-2026-A1B2C3"
                required
            >
            <button type="submit" class="btn-buscar">Buscar</button>
        </form>

        @if ($errors->any())
            <div class="alerta-error">
                {{ $errors->first() }}
            </div>
        @endif

        @if (request()->filled('codigo'))
            @if (isset($solicitud) && $solicitud)
                <div class="resultado-card">
                    <div class="resultado-header">
                        <span class="codigo-tag">{{ $solicitud->codigo_seguimiento }}</span>
                        <span class="estado-pill estado-{{ $solicitud->estado }}">
                            {{ str_replace('_', ' ', $solicitud->estado) }}
                        </span>
                    </div>

                    <div class="datos-grid">
                        <div class="dato-item">
                            <span>Solicitante</span>
                            <strong>{{ $solicitud->nombres }} {{ $solicitud->apellidos }}</strong>
                        </div>
                        <div class="dato-item">
                            <span>Tipo de trámite</span>
                            <strong>{{ $solicitud->tipo_tramite === 'pasaporte' ? 'Pasaporte' : 'Cédula de identidad' }}</strong>
                        </div>
                        <div class="dato-item">
                            <span>Motivo</span>
                            <strong>{{ ucfirst(str_replace('_', ' ', $solicitud->motivo_tramite)) }}</strong>
                        </div>
                        <div class="dato-item">
                            <span>Fecha de registro</span>
                            <strong>{{ $solicitud->created_at?->format('d/m/Y H:i') }}</strong>
                        </div>
                    </div>

                    @if (!empty($solicitud->notas_admin))
                        <div class="comentario-admin">
                            <strong>Observación del organismo:</strong> {{ $solicitud->notas_admin }}
                        </div>
                    @endif
                </div>
            @else
                <div class="alerta-vacia">
                    No se encontró ninguna solicitud con el código <strong>{{ request('codigo') }}</strong>. Verifica que esté escrito correctamente.
                </div>
            @endif
        @endif
    </div>
</div>
</body>
</html>