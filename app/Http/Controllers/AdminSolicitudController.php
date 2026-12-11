<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminSolicitudController extends Controller
{
    public function dashboard()
    {
        $totalSolicitudes = Solicitud::count();

        $porEstado = [
            'pendiente' => Solicitud::where('estado', 'pendiente')->count(),
            'en_revision' => Solicitud::where('estado', 'en_revision')->count(),
            'aprobada' => Solicitud::where('estado', 'aprobada')->count(),
            'rechazada' => Solicitud::where('estado', 'rechazada')->count(),
        ];

        $porTramite = [
            'cedula_identidad' => Solicitud::where('tipo_tramite', 'cedula_identidad')->count(),
            'pasaporte' => Solicitud::where('tipo_tramite', 'pasaporte')->count(),
        ];

        $recientes = Solicitud::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalSolicitudes',
            'porEstado',
            'porTramite',
            'recientes'
        ));
    }

    public function index(Request $request)
    {
        $query = Solicitud::query();

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('tipo_tramite')) {
            $query->where('tipo_tramite', $request->tipo_tramite);
        }

        if ($request->filled('codigo')) {
            $query->where('codigo_seguimiento', 'like', '%' . strtoupper(trim($request->codigo)) . '%');
        }

        $solicitudes = $query->latest()->paginate(15)->withQueryString();

        return view('admin.solicitudes.index', compact('solicitudes'));
    }

    public function show(Solicitud $solicitud)
    {
        $solicitud->load('revisor');
        return view('admin.solicitudes.show', compact('solicitud'));
    }

    public function update(Request $request, Solicitud $solicitud)
    {
        $validated = $request->validate([
            'estado' => ['required', Rule::in(['pendiente', 'en_revision', 'aprobada', 'rechazada'])],
            'notas_admin' => ['nullable', 'string', 'max:1500'],
        ]);

        $solicitud->estado = $validated['estado'];
        $solicitud->notas_admin = $validated['notas_admin'] ?? null;
        $solicitud->revisado_por = Auth::id();
        $solicitud->save();

        return redirect()
            ->route('admin.solicitudes.show', $solicitud)
            ->with('mensaje_exito', 'Solicitud actualizada correctamente.');
    }
}