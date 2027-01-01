<?php

namespace App\Http\Requests;

use App\Models\Docente;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDocenteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esStaff() ?? false;
    }

    public function rules(): array
    {
        $docente = $this->route('docente');

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required', 'email', 'max:100',
                Rule::unique('users', 'email')->ignore($docente?->user_id),
            ],
            'password' => $docente
                ? ['nullable', 'string', 'min:8', 'confirmed']
                : ['required', 'string', 'min:8', 'confirmed'],
            'rfc' => [
                'required', 'string', 'max:13', 'uppercase',
                Rule::unique('docentes', 'rfc')->ignore($docente?->id),
            ],
            'cedula_profesional' => [
                'required', 'string', 'max:20',
                Rule::unique('docentes', 'cedula_profesional')->ignore($docente?->id),
            ],
            'especialidad' => ['required', 'string', 'max:100'],
            'fecha_ingreso' => ['required', 'date'],
            'activo' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nombre completo',
            'email' => 'correo institucional',
            'password' => 'contraseña',
            'password_confirmation' => 'confirmación de contraseña',
            'rfc' => 'RFC',
            'cedula_profesional' => 'cédula profesional',
            'especialidad' => 'especialidad',
            'fecha_ingreso' => 'fecha de ingreso',
            'activo' => 'activo',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Ya existe un usuario con ese correo.',
            'rfc.unique' => 'Ya existe un docente con ese RFC.',
            'cedula_profesional.unique' => 'Ya existe un docente con esa cédula profesional.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
            'fecha_ingreso.date' => 'La fecha de ingreso no es válida.',
        ];
    }
}
