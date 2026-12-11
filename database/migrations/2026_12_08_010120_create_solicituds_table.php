<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitudes', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_seguimiento', 32)->unique();

            // Datos de la persona natural
            $table->string('nombres', 120);
            $table->string('apellidos', 120);
            $table->string('nacionalidad', 60);
            $table->date('fecha_nacimiento');
            $table->text('documento_identidad')->nullable();
            $table->string('correo', 150);
            $table->string('telefono', 30);

            // Detalles del trámite
            $table->enum('tipo_tramite', ['cedula_identidad', 'pasaporte']);
            $table->enum('motivo_tramite', ['primera_vez', 'renovacion', 'duplicado', 'deterioro']);
            $table->text('observaciones')->nullable();

            // Gestión y trazabilidad administrativa
            $table->enum('estado', ['pendiente', 'en_revision', 'aprobada', 'rechazada'])
                  ->default('pendiente');
            $table->text('notas_admin')->nullable();
            $table->foreignId('revisado_por')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['tipo_tramite', 'estado', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes');
    }
};