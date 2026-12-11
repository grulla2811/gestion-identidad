<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tablero de Indicadores</title>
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
        .topbar a:hover {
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
        h1, h2 {
            font-family: 'Space Grotesk', sans-serif;
            color: var(--bosque);
            letter-spacing: -0.02em;
        }
        h1 {
            margin: 0 0 20px;
            font-size: 1.65rem;
        }
        h2 {
            margin: 28px 0 16px;
            font-size: 1.3rem;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }
        .grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }
        @media (max-width: 900px) {
            .grid-3, .grid-4 { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 560px) {
            .grid-3, .grid-4 { grid-template-columns: 1fr; }
        }
        .kpi {
            background: var(--superficie);
            border: 1px solid var(--borde);
            border-left: 4px solid var(--bosque);
            border-radius: 12px;
            padding: 20px 22px;
            box-shadow: 0 6px 18px rgba(20, 61, 50, 0.05);
        }
        .kpi.acento { border-left-color: var(--acento); }
        .kpi.bosque-claro { border-left-color: #2a7b64; }
        .kpi.alerta { border-left-color: #c53030; }
        .kpi.info { border-left-color: #2b6cb0; }
        .kpi-titulo {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--texto-suave);
            margin-bottom: 10px;
        }
        .kpi-valor {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--texto);
            font-variant-numeric: tabular-nums;
        }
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
        .enlace-accion {
            color: var(--acento);
            font-weight: 600;
            text-decoration: none;
        }
        .enlace-accion:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="topbar">
    <div class="topbar-links">
        <a href="{{ route('admin.dashboard') }}">Tablero de Indicadores</a>
        <a href="{{ route('admin.solicitudes.index') }}">Gestionar Solicitudes</a>
    </div>
    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
        @csrf
        <button type="submit" class="btn-salir">Cerrar sesión</button>
    </form>
</div>

<div class="contenedor">
    <h1>Resumen General de Trámites</h1>

    <div class="grid-3">
        <div class="kpi">
            <div class="kpi-titulo">Total de solicitudes</div>
            <div class="kpi-valor">{{ $totalSolicitudes ?? 0 }}</div>
        </div>
        <div class="kpi bosque-claro">
            <div class="kpi-titulo">Cédulas de identidad</div>
            <div class="kpi-valor">{{ $totalCedulas ?? 0 }}</div>
        </div>
        <div class="kpi acento">
            <div class="kpi-titulo">Pasaportes</div>
            <div class="kpi-valor">{{ $totalPasaportes ?? 0 }}</div>
        </div>
    </div>

    <h2>Distribución por Estado</h2>
    <div class="grid-4">
        <div class="kpi acento">
            <div class="kpi-titulo">Pendientes</div>
            <div class="kpi-valor">{{ $pendientes ?? 0 }}</div>
        </div>
        <div class="kpi info">
            <div class="kpi-titulo">En revisión</div>
            <div class="kpi-valor">{{ $enRevision ?? 0 }}</div>
        </div>
        <div class="kpi bosque-claro">
            <div class="kpi-titulo">Aprobadas</div>
            <div class="kpi-valor">{{ $aprobadas ?? 0 }}</div>
        </div>
        <div class="kpi alerta">
            <div class="kpi-titulo">Rechazadas</div>
            <div class="kpi-valor">{{ $rechazadas ?? 0 }}</div>
        </div>
    </div>

    <h2>Últimas Solicitudes Recibidas</h2>
    <div class="tabla-caja">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Solicitante</th>
                    <th>Trámite</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ultimasSolicitudes ?? [] as $item)
                    <tr>
                        <td class="codigo">{{ $item->codigo_seguimiento }}</td>
                        <td>{{ $item->nombres }} {{ $item->apellidos }}</td>
                        <td>{{ $item->tipo_tramite === 'pasaporte' ? 'Pasaporte' : 'Cédula de identidad' }}</td>
                        <td>{{ strtoupper(str_replace('_', ' ', $item->estado)) }}</td>
                        <td>{{ $item->created_at?->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.solicitudes.show', $item) }}" class="enlace-accion">Revisar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color: var(--texto-suave);">No hay solicitudes registradas aún.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>