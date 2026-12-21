<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTutorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esStaff() ?? false;
    }

    /**
     * Si el correo viene vacío en alta, se asigna uno institucional único
     * basado en el NIA... no aplica para tutores: se usa el nombre.
     */
    protected function prepareForValidation(): void
    {
        if ($this->routeIs('tutores.store') && ! $this->filled('email')) {
            $base = 'tutor'.preg_replace('/[^a-z0-9]/i', '', strtolower($this->input('nombre', '')));
            $this->merge(['email' => $base.'@tutores.control-escolar.test']);
        }
    }

    public function rules(): array
    {
        $tutor = $this->route('tutor');
        $esAlta = $this->routeIs('tutores.store');

        $password = ['string', 'min:10', 'confirmed', 'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/', 'regex:/[^A-Za-z0-9]/'];
        array_unshift($password, $esAlta ? 'required' : 'nullable');

        return [
            // Datos de acceso
            'nombre' => ['required', 'string', 'max:60'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($tutor?->user_id)],
            'password' => $password,

            // Datos del tutor
            'apellido_paterno' => ['required', 'string', 'max:60'],
            'apellido_materno' => ['nullable', 'string', 'max:60'],
            'parentesco' => ['required', Rule::in(['Madre', 'Padre', 'Abuelo/a', 'Tío/a', 'Hermano/a', 'Tutor legal', 'Otro'])],
            'telefono' => ['required', 'string', 'regex:/^\d{10}$/'],
            'ocupacion' => ['nullable', 'string', 'max:100'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'rfc' => ['nullable', 'string', 'size:13', 'regex:/^[A-ZÑ&]{4}\d{6}[A-Z\d]{3}$/', Rule::unique('tutores', 'rfc')->ignore($tutor?->id)],
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre' => 'nombre',
            'email' => 'correo',
            'password' => 'contraseña',
            'apellido_paterno' => 'apellido paterno',
            'parentesco' => 'parentesco',
            'telefono' => 'teléfono',
            'rfc' => 'RFC',
        ];
    }

    public function messages(): array
    {
        return [
            'telefono.regex' => 'El teléfono debe tener 10 dígitos.',
            'rfc.size' => 'El RFC debe tener 13 caracteres.',
            'rfc.regex' => 'El RFC no tiene un formato válido (ej. GAXA800101H23).',
            'password.regex' => 'La contraseña debe contener al menos una mayúscula, una minúscula, un número y un símbolo.',
        ];
    }
}
