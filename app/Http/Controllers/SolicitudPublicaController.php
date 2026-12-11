<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSolicitudRequest;
use App\Models\Solicitud;
use Illuminate\Http\Request;

class SolicitudPublicaController extends Controller
{
    public function create()
    {
        return view('publico.solicitud');
    }

    public function store(StoreSolicitudRequest $request)
    {
        $datos = $request->validated();

        $prefijo = $datos['tipo_tramite'] === 'pasaporte' ? 'PAS' : 'CED';

        do {
            $aleatorio = strtoupper(bin2hex(random_bytes(3)));
            $codigo = "{$prefijo}-" . date('Y') . "-{$aleatorio}";
        } while (Solicitud::where('codigo_seguimiento', $codigo)->exists());

        $datos['codigo_seguimiento'] = $codigo;

        $solicitud = Solicitud::create($datos);

        return redirect()
            ->route('solicitudes.create')
            ->with('codigo_generado', $solicitud->codigo_seguimiento);
    }

    public function consultar(Request $request)
    {
        $solicitud = null;

        if ($request->filled('codigo')) {
            $request->validate([
                'codigo' => ['required', 'string', 'max:32', 'regex:/^(PAS|CED)-\d{4}-[A-F0-9]{6}$/i'],
            ], [
                'codigo.regex' => 'El formato del código debe ser como PAS-2026-A1B2C3 o CED-2026-A1B2C3.',
            ]);

            $solicitud = Solicitud::where('codigo_seguimiento', strtoupper(trim($request->codigo)))
                ->first();

            if (! $solicitud) {
                return back()
                    ->withInput()
                    ->withErrors(['codigo' => 'No se encontró ninguna solicitud con ese código.']);
            }
        }

        return view('publico.consultar', compact('solicitud'));
    }
}