<?php

namespace App\Http\Requests;

use App\Models\Grupo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGrupoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esStaff() ?? false;
    }

    public function rules(): array
    {
        $grupo = $this->route('grupo');

        return [
            'grado_id' => ['required', Rule::exists('grados', 'id')],
            'ciclo_escolar_id' => ['required', Rule::exists('ciclos_escolares', 'id')],
            'nombre_grupo' => [
                'required', 'string', 'max:30',
                Rule::unique('grupos', 'nombre_grupo')
                    ->ignore($grupo?->id)
                    ->where('grado_id', $this->input('grado_id'))
                    ->where('ciclo_escolar_id', $this->input('ciclo_escolar_id')),
            ],
            'capacidad' => ['required', 'integer', 'min:1', 'max:80'],
            'tutor_docente_id' => ['nullable', Rule::exists('docentes', 'id')->where('activo', true)],
            'activo' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'grado_id' => 'grado',
            'ciclo_escolar_id' => 'ciclo escolar',
            'nombre_grupo' => 'nombre del grupo',
            'capacidad' => 'capacidad',
            'tutor_docente_id' => 'tutor del grupo',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_grupo.unique' => 'Ya existe un grupo con ese nombre en el grado y ciclo seleccionados.',
            'capacidad.min' => 'La capacidad debe ser al menos 1 alumno.',
            'capacidad.max' => 'La capacidad no puede superar 80 alumnos.',
        ];
    }
}
