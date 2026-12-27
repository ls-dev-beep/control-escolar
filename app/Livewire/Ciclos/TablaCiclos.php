<?php

namespace App\Livewire\Ciclos;

use App\Models\BitacoraAuditoria;
use App\Models\CicloEscolar;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\Component;

/**
 * Listado de ciclos escolares con formulario en línea (alta y edición).
 */
class TablaCiclos extends Component
{
    use AuthorizesRequests;

    public bool $mostrandoForm = false;
    public ?int $editandoId = null;

    public string $nombre = '';
    public string $fechaInicio = '';
    public string $fechaFin = '';
    public bool $activo = false;

    public string $mensaje = '';
    public bool $mensajeEsError = false;

    public function mount(): void
    {
        $this->authorize('viewAny', CicloEscolar::class);
    }

    public function nuevo(): void
    {
        $this->authorize('create', CicloEscolar::class);

        $this->reset(['nombre', 'fechaInicio', 'fechaFin', 'editandoId']);
        $this->activo = false;
        $this->mensaje = '';
        $this->mostrandoForm = true;
        $this->resetValidation();
    }

    public function editar(int $id): void
    {
        $ciclo = CicloEscolar::findOrFail($id);
        $this->authorize('update', $ciclo);

        $this->editandoId = $ciclo->id;
        $this->nombre = $ciclo->nombre;
        $this->fechaInicio = $ciclo->fecha_inicio->format('Y-m-d');
        $this->fechaFin = $ciclo->fecha_fin->format('Y-m-d');
        $this->activo = (bool) $ciclo->activo;
        $this->mensaje = '';
        $this->mostrandoForm = true;
        $this->resetValidation();
    }

    public function cancelar(): void
    {
        $this->mostrandoForm = false;
        $this->mensaje = '';
        $this->resetValidation();
    }

    public function guardar(): void
    {
        $ciclo = $this->editandoId ? CicloEscolar::findOrFail($this->editandoId) : null;
        $this->authorize($ciclo ? 'update' : 'create', $ciclo ?? CicloEscolar::class);

        // Las cadenas vacías se tratan como null para que 'nullable' funcione
        $datos = [];
        foreach (array_keys($this->reglas()) as $campo) {
            $valor = $this->{$campo};
            $datos[$campo] = is_string($valor) && trim($valor) === '' ? null : $valor;
        }

        Validator::make($datos, $this->reglas(), $this->mensajes(), $this->atributos())->validate();

        DB::transaction(function () use ($ciclo) {
            if ($this->activo) {
                // Solo puede haber un ciclo vigente a la vez
                CicloEscolar::where('activo', true)
                    ->when($ciclo, fn ($q) => $q->where('id', '!=', $ciclo->id))
                    ->update(['activo' => false]);
            }

            $valores = [
                'nombre' => $this->nombre,
                'fecha_inicio' => $this->fechaInicio,
                'fecha_fin' => $this->fechaFin,
                'activo' => $this->activo,
            ];

            if ($ciclo) {
                $antes = $ciclo->only(['nombre', 'fecha_inicio', 'fecha_fin', 'activo']);
                $ciclo->update($valores);

                BitacoraAuditoria::registrar('editar', 'ciclo_escolar', $ciclo->id, [
                    'antes' => $antes,
                    'despues' => $valores,
                ]);
            } else {
                $ciclo = CicloEscolar::create($valores);

                BitacoraAuditoria::registrar('crear', 'ciclo_escolar', $ciclo->id, [
                    'nombre' => $ciclo->nombre,
                    'activo' => $ciclo->activo,
                ]);
            }
        });

        $this->mensaje = 'Ciclo escolar guardado correctamente.';
        $this->mensajeEsError = false;
        $this->mostrandoForm = false;
        $this->reset(['nombre', 'fechaInicio', 'fechaFin', 'editandoId']);
        $this->activo = false;
    }

    public function eliminar(int $id): void
    {
        $ciclo = CicloEscolar::findOrFail($id);
        $this->authorize('delete', $ciclo);

        if ($ciclo->grupos()->exists()) {
            $this->mensaje = 'No se puede eliminar: el ciclo tiene grupos registrados.';
            $this->mensajeEsError = true;

            return;
        }

        DB::transaction(function () use ($ciclo) {
            $ciclo->delete();

            BitacoraAuditoria::registrar('eliminar', 'ciclo_escolar', $ciclo->id, [
                'nombre' => $ciclo->nombre,
            ]);
        });

        $this->mensaje = 'Ciclo escolar eliminado.';
        $this->mensajeEsError = false;

        if ($this->editandoId === $ciclo->id) {
            $this->cancelar();
        }
    }

    protected function reglas(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:60', Rule::unique('ciclos_escolares', 'nombre')->ignore($this->editandoId)],
            'fechaInicio' => ['required', 'date'],
            'fechaFin' => ['required', 'date', 'after:fechaInicio'],
            'activo' => ['boolean'],
        ];
    }

    protected function atributos(): array
    {
        return [
            'nombre' => 'nombre del ciclo',
            'fechaInicio' => 'fecha de inicio',
            'fechaFin' => 'fecha de fin',
        ];
    }

    protected function mensajes(): array
    {
        return [
            'fechaFin.after' => 'La fecha de fin debe ser posterior a la fecha de inicio.',
            'nombre.unique' => 'Ya existe un ciclo con ese nombre.',
        ];
    }

    public function render()
    {
        $this->authorize('viewAny', CicloEscolar::class);

        return view('livewire.ciclos.tabla-ciclos', [
            'ciclos' => CicloEscolar::orderByDesc('fecha_inicio')->withCount('grupos')->get(),
        ]);
    }
}
