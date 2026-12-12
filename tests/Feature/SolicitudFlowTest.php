<?php

namespace Tests\Feature;

use App\Models\Solicitud;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SolicitudFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_ciudadano_puede_registrar_solicitud_y_ver_codigo_generado(): void
    {
        $response = $this->post(route('solicitudes.store'), [
            'nombres' => 'Ana María',
            'apellidos' => 'Pérez Gómez',
            'nacionalidad' => 'Venezolana',
            'fecha_nacimiento' => '1995-05-10',
            'tipo_tramite' => 'pasaporte',
            'motivo_tramite' => 'renovacion',
            'documento_identidad' => 'V12345678',
            'correo' => 'ana@example.com',
            'telefono' => '+58 412-1234567',
            'observaciones' => 'Prueba de registro',
        ]);

        $response->assertRedirect(route('solicitudes.create'));
        $response->assertSessionHas('codigo_generado');

        $codigo = session('codigo_generado');

        $this->followRedirects($response)
            ->assertOk()
            ->assertSee($codigo);
    }

    public function test_consulta_muestra_notas_admin_y_errores_de_formato(): void
    {
        $solicitud = Solicitud::create([
            'codigo_seguimiento' => 'PAS-2026-A1B2C3',
            'nombres' => 'Carlos',
            'apellidos' => 'Ruiz',
            'nacionalidad' => 'Venezolana',
            'fecha_nacimiento' => '1990-01-15',
            'documento_identidad' => 'V99887766',
            'correo' => 'carlos@example.com',
            'telefono' => '04141234567',
            'tipo_tramite' => 'pasaporte',
            'motivo_tramite' => 'primera_vez',
        ]);

        $solicitud->estado = 'en_revision';
        $solicitud->notas_admin = 'Recaudos validados correctamente.';
        $solicitud->save();

        $this->get(route('solicitudes.consultar', ['codigo' => 'PAS-2026-A1B2C3']))
            ->assertOk()
            ->assertSee('PAS-2026-A1B2C3')
            ->assertSee('Recaudos validados correctamente.');

        $errorResponse = $this->from(route('solicitudes.consultar'))
            ->get(route('solicitudes.consultar', ['codigo' => 'INVALIDO']));

        $errorResponse->assertRedirect(route('solicitudes.consultar'));
        $this->followRedirects($errorResponse)
            ->assertOk()
            ->assertSee('El formato del código debe ser como PAS-2026-A1B2C3 o CED-2026-A1B2C3.');
    }

    public function test_dashboard_admin_muestra_totales_y_recientes(): void
    {
        $admin = User::factory()->create();

        Solicitud::create([
            'codigo_seguimiento' => 'CED-2026-112233',
            'nombres' => 'Lucía',
            'apellidos' => 'Méndez',
            'nacionalidad' => 'Venezolana',
            'fecha_nacimiento' => '1998-07-20',
            'documento_identidad' => null,
            'correo' => 'lucia@example.com',
            'telefono' => '04241112233',
            'tipo_tramite' => 'cedula_identidad',
            'motivo_tramite' => 'primera_vez',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalSolicitudes', 1)
            ->assertViewHas('totalCedulas', 1)
            ->assertViewHas('totalPasaportes', 0)
            ->assertViewHas('pendientes', 1)
            ->assertSee('CED-2026-112233')
            ->assertSee('Lucía Méndez');
    }
}
