<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Solicitudes</title>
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
            min-height: 100vh;
        }
        .topbar {
            background: var(--bosque);
            color: #ffffff;
            padding: 15px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            border-bottom: 3px solid var(--acento);
        }
        .topbar-links {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .topbar a {
            color: #e6efe9;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.94rem;
            padding: 5px 2px;
            border-bottom: 2px solid transparent;
            transition: color 0.15s, border-color 0.15s;
        }
        .topbar a:hover, .topbar a.activo {
            color: #ffffff;
            border-bottom-color: var(--acento);
        }
        .btn-salir {
            background: var(--acento);
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-family: inherit;
            font-size: 0.88rem;
            cursor: pointer;
            transition: background 0.15s;
        }
        .btn-salir:hover { background: #a85a20; }
        .contenedor {
            max-width: 1080px;
            margin: 0 auto;
            padding: 32px 20px 44px;
        }
        h1 {
            font-family: 'Space Grotesk', sans-serif;
            color: var(--bosque);
            letter-spacing: -0.02em;
            margin: 0 0 22px;
            font-size: 1.65rem;
        }
        .filtros-caja {
            background: var(--superficie);
            border: 1px solid var(--borde);
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 22px;
            box-shadow: 0 6px 18px rgba(20, 61, 50, 0.05);
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }
        .filtros-caja input,
        .filtros-caja select {
            padding: 10px 13px;
            border: 1px solid #d5cec0;
            background: #fcfbf8;
            border-radius: 9px;
            font-family: inherit;
            font-size: 0.92rem;
            color: var(--texto);
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        }
        .filtros-caja input {
            min-width: 220px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.86rem;
        }
        .filtros-caja input:focus,
        .filtros-caja select:focus {
            outline: none;
            background: #ffffff;
            border-color: var(--bosque);
            box-shadow: 0 0 0 3px rgba(20, 61, 50, 0.12);
        }
        .btn-filtrar {
            background: var(--bosque);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 9px;
            font-weight: 600;
            font-family: inherit;
            font-size: 0.92rem;
            cursor: pointer;
            transition: background 0.15s, transform 0.15s;
        }
        .btn-filtrar:hover {
            background: var(--bosque-medio);
            transform: translateY(-1px);
        }
        .btn-limpiar {
            background: #ede9df;
            color: var(--texto);
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 9px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: background 0.15s;
        }
        .btn-limpiar:hover { background: #e2dccf; }
        .tabla-caja {
            background: var(--superficie);
            border: 1px solid var(--borde);
            border-radius: 14px;
            overflow-x: auto;
            box-shadow: 0 8px 24px rgba(20, 61, 50, 0.05);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }
        th {
            background: #faf8f4;
            color: var(--texto-suave);
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            text-align: left;
            padding: 14px 18px;
            border-bottom: 1px solid var(--borde);
        }
        td {
            padding: 14px 18px;
            border-bottom: 1px solid #f0ece3;
            color: var(--texto);
            vertical-align: middle;
        }
        tr:last-child td { border-bottom: none; }
        .codigo {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            color: var(--bosque);
        }
        .estado-pill {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .estado-pendiente { background: #fef3c7; color: #92400e; }
        .estado-en_revision { background: #e0f2fe; color: #075985; }
        .estado-aprobada { background: #d1fae5; color: #065f46; }
        .estado-rechazada { background: #fee2e2; color: #991b1b; }
        .enlace-gestionar {
            color: var(--acento);
            font-weight: 600;
            text-decoration: none;
        }
        .enlace-gestionar:hover { text-decoration: underline; }
        .paginacion {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="topbar">
    <div class="topbar-links">
        <a href="{{ route('admin.dashboard') }}">Tablero de Indicadores</a>
        <a href="{{ route('admin.solicitudes.index') }}" class="activo">Gestionar Solicitudes</a>
    </div>
    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
        @csrf
        <button type="submit" class="btn-salir">Cerrar sesión</button>
    </form>
</div>

<div class="contenedor">
    <h1>Listado de Solicitudes</h1>

    <form action="{{ route('admin.solicitudes.index') }}" method="GET" class="filtros-caja">
        <input
            type="text"
            name="codigo"
            value="{{ request('codigo') }}"
            placeholder="Código (ej. PAS-2026-...)"
        >

        <select name="tipo_tramite">
            <option value="">Todos los trámites</option>
            <option value="cedula_identidad" @selected(request('tipo_tramite') === 'cedula_identidad')>Cédula de identidad</option>
            <option value="pasaporte" @selected(request('tipo_tramite') === 'pasaporte')>Pasaporte</option>
        </select>

        <select name="estado">
            <option value="">Todos los estados</option>
            <option value="pendiente" @selected(request('estado') === 'pendiente')>Pendiente</option>
            <option value="en_revision" @selected(request('estado') === 'en_revision')>En revisión</option>
            <option value="aprobada" @selected(request('estado') === 'aprobada')>Aprobada</option>
            <option value="rechazada" @selected(request('estado') === 'rechazada')>Rechazada</option>
        </select>

        <button type="submit" class="btn-filtrar">Filtrar</button>
        <a href="{{ route('admin.solicitudes.index') }}" class="btn-limpiar">Limpiar</a>
    </form>

    <div class="tabla-caja">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Solicitante</th>
                    <th>Trámite</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($solicitudes as $solicitud)
                    <tr>
                        <td class="codigo">{{ $solicitud->codigo_seguimiento }}</td>
                        <td>{{ $solicitud->nombres }} {{ $solicitud->apellidos }}</td>
                        <td>{{ $solicitud->tipo_tramite === 'pasaporte' ? 'Pasaporte' : 'Cédula de identidad' }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $solicitud->motivo_tramite)) }}</td>
                        <td>
                            <span class="estado-pill estado-{{ $solicitud->estado }}">
                                {{ str_replace('_', ' ', $solicitud->estado) }}
                            </span>
                        </td>
                        <td>{{ $solicitud->created_at?->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.solicitudes.show', $solicitud) }}" class="enlace-gestionar">Gestionar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; color: var(--texto-suave);">No se encontraron solicitudes con esos criterios.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (method_exists($solicitudes, 'links'))
        <div class="paginacion">
            {{ $solicitudes->withQueryString()->links() }}
        </div>
    @endif
</div>
</body>
</html>