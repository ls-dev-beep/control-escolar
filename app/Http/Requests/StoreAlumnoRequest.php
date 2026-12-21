<?php

namespace App\Http\Requests;

use App\Models\Alumno;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAlumnoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esStaff() ?? false;
    }

    /**
     * Si el NIA viene vacío, se asigna automáticamente el siguiente disponible.
     */
    protected function prepareForValidation(): void
    {
        if ($this->routeIs('alumnos.store') && ! $this->filled('nia')) {
            $this->merge(['nia' => Alumno::siguienteNia()]);
        }
    }

    public function rules(): array
    {
        $alumno = $this->route('alumno');
        $esAlta = $this->routeIs('alumnos.store');

        $password = ['string', 'min:10', 'confirmed', 'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/', 'regex:/[^A-Za-z0-9]/'];
        array_unshift($password, $esAlta ? 'required' : 'nullable');

        return [
            // Datos del usuario
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($alumno?->user_id)],
            'password' => $password,

            // Datos del alumno
            'curp' => ['required', 'string', 'size:18', 'regex:/^[A-Z]{4}\d{6}[HM][A-Z]{5}[A-Z\d]\d$/', Rule::unique('alumnos', 'curp')->ignore($alumno?->id)],
            'nia' => ['required', 'string', 'max:20', 'regex:/^\d+$/', Rule::unique('alumnos', 'nia')->ignore($alumno?->id)],
            'sexo' => ['required', Rule::in(['M', 'F', 'Otro'])],
            'fecha_nacimiento' => ['required', 'date', 'before:today', 'after:2006-01-01', 'before:2013-01-01'],
            'tipo_sangre' => ['nullable', Rule::in(['O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-'])],
            'alergias' => ['nullable', 'string', 'max:500'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'municipio' => ['nullable', 'string', 'max:100'],
            'estado' => ['nullable', 'string', 'max:100'],
            'cp' => ['nullable', 'string', 'size:5', 'regex:/^\d{5}$/'],
            'telefono' => ['nullable', 'string', 'regex:/^\d{10}$/'],
            'tutor_id' => ['required', Rule::exists('tutores', 'id')->where('activo', true)],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nombre completo',
            'email' => 'correo',
            'password' => 'contraseña',
            'curp' => 'CURP',
            'nia' => 'NIA',
            'fecha_nacimiento' => 'fecha de nacimiento',
            'tutor_id' => 'tutor',
        ];
    }

    public function messages(): array
    {
        return [
            'curp.regex' => 'El CURP no tiene un formato válido (debe ser de 18 caracteres).',
            'nia.regex' => 'El NIA solo debe contener números.',
            'fecha_nacimiento.before' => 'El alumno debe ser menor de 20 años.',
            'fecha_nacimiento.after' => 'El alumno debe tener al menos 14 años.',
            'telefono.regex' => 'El teléfono debe tener 10 dígitos.',
            'cp.regex' => 'El código postal debe tener 5 dígitos.',
            'password.regex' => 'La contraseña debe contener al menos una mayúscula, una minúscula, un número y un símbolo.',
        ];
    }
}
