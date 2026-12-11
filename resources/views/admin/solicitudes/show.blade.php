<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Solicitud {{ $solicitud->codigo_seguimiento }}</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f4f6f9; color: #1f2937; margin: 0; }
        .topbar { background: #1e293b; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        .topbar a { color: #e2e8f0; text-decoration: none; margin-right: 18px; font-weight: 600; font-size: 0.92rem; }
        .btn-salir { background: #ef4444; color: #fff; border: none; padding: 7px 14px; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .contenedor { max-width: 820px; margin: 24px auto; padding: 0 20px; }
        .card { background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.05); margin-bottom: 20px; }
        .fila { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #e2e8f0; font-size: 0.94rem; }
        .fila:last-child { border-bottom: none; }
        .etiqueta { color: #64748b; font-weight: 600; }
        label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem; }
        select, textarea { width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; margin-bottom: 16px; }
        .btn-guardar { background: #10b981; color: #fff; border: none; padding: 11px 20px; border-radius: 6px; font-size: 0.95rem; font-weight: 600; cursor: pointer; }
        .exito { background: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 14px; border-radius: 8px; margin-bottom: 18px; }
    </style>
</head>
<body>
<div class="topbar">
    <div>
        <a href="{{ route('admin.dashboard') }}">Tablero de Indicadores</a>
        <a href="{{ route('admin.solicitudes.index') }}">Gestionar Solicitudes</a>
    </div>
    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
        @csrf
        <button type="submit" class="btn-salir">Cerrar sesión</button>
    </form>
</div>

<div class="contenedor">
    <h1>Solicitud {{ $solicitud->codigo_seguimiento }}</h1>

    @if (session('mensaje_exito'))
        <div class="exito">{{ session('mensaje_exito') }}</div>
    @endif

    <div class="card">
        <div class="fila"><span class="etiqueta">Solicitante</span><span>{{ $solicitud->nombres }} {{ $solicitud->apellidos }}</span></div>
        <div class="fila"><span class="etiqueta">Nacionalidad</span><span>{{ $solicitud->nacionalidad }}</span></div>
        <div class="fila"><span class="etiqueta">Fecha de nacimiento</span><span>{{ $solicitud->fecha_nacimiento->format('d/m/Y') }}</span></div>
        <div class="fila"><span class="etiqueta">Documento de identidad</span><strong>{{ $solicitud->documento_identidad ?: 'No aplica (Primera vez)' }}</strong></div>
        <div class="fila"><span class="etiqueta">Correo</span><span>{{ $solicitud->correo }}</span></div>
        <div class="fila"><span class="etiqueta">Teléfono</span><span>{{ $solicitud->telefono }}</span></div>
        <div class="fila"><span class="etiqueta">Trámite</span><span>{{ $solicitud->tipo_tramite === 'pasaporte' ? 'Pasaporte' : 'Cédula de identidad' }} ({{ ucfirst(str_replace('_', ' ', $solicitud->motivo_tramite)) }})</span></div>
        <div class="fila"><span class="etiqueta">Observaciones del ciudadano</span><span>{{ $solicitud->observaciones ?: 'Ninguna' }}</span></div>
        <div class="fila"><span class="etiqueta">Última revisión por</span><span>{{ $solicitud->revisor?->name ?? 'Sin revisar aún' }}</span></div>
    </div>

    <div class="card">
        <h2 style="margin-top:0; font-size:1.15rem;">Dictamen Administrativo</h2>
        <form action="{{ route('admin.solicitudes.update', $solicitud) }}" method="POST">
            @csrf
            @method('PATCH')

            <label for="estado">Estado del trámite</label>
            <select id="estado" name="estado" required>
                <option value="pendiente" @selected($solicitud->estado === 'pendiente')>Pendiente</option>
                <option value="en_revision" @selected($solicitud->estado === 'en_revision')>En revisión</option>
                <option value="aprobada" @selected($solicitud->estado === 'aprobada')>Aprobada</option>
                <option value="rechazada" @selected($solicitud->estado === 'rechazada')>Rechazada</option>
            </select>

            <label for="notas_admin">Notas internas del administrador</label>
            <textarea id="notas_admin" name="notas_admin" rows="4" maxlength="1500">{{ old('notas_admin', $solicitud->notas_admin) }}</textarea>

            <button type="submit" class="btn-guardar">Guardar dictamen</button>
        </form>
    </div>
</div>
</body>
</html>