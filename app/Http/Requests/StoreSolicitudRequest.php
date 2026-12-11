<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSolicitudRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombres' => ['required', 'string', 'min:2', 'max:120', 'regex:/^[\pL\s\-]+$/u'],
            'apellidos' => ['required', 'string', 'min:2', 'max:120', 'regex:/^[\pL\s\-]+$/u'],
            'nacionalidad' => ['required', 'string', 'min:3', 'max:60'],
            'fecha_nacimiento' => ['required', 'date', 'before:today', 'after:1900-01-01'],
            'tipo_tramite' => ['required', Rule::in(['cedula_identidad', 'pasaporte'])],
            'motivo_tramite' => ['required', Rule::in(['primera_vez', 'renovacion', 'duplicado', 'deterioro'])],
            'documento_identidad' => [
                Rule::requiredIf(function () {
                    return $this->input('tipo_tramite') === 'pasaporte'
                        || $this->input('motivo_tramite') !== 'primera_vez';
                }),
                'nullable',
                'string',
                'min:5',
                'max:20',
                'regex:/^[A-Za-z0-9\-]+$/',
            ],
            'correo' => ['required', 'email:rfc', 'max:150'],
            'telefono' => ['required', 'string', 'min:7', 'max:30', 'regex:/^[0-9\+\-\s\(\)]+$/'],
            'observaciones' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombres.regex' => 'Los nombres solo pueden contener letras y espacios.',
            'apellidos.regex' => 'Los apellidos solo pueden contener letras y espacios.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
            'documento_identidad.required' => 'El número de documento es obligatorio para pasaportes o trámites distintos a primera vez.',
            'documento_identidad.regex' => 'El documento solo puede contener letras, números y guiones.',
            'telefono.regex' => 'El formato del teléfono no es válido.',
        ];
    }
}   