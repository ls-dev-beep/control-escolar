<?php

namespace App\Livewire\Grupos;

use App\Models\Alumno;
use App\Models\BitacoraAuditoria;
use App\Models\Grupo;
use App\Models\GrupoAlumno;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

/**
 * Inscripción y baja de alumnos dentro de un grupo (por ciclo escolar).
 */
class AsignarAlumnos extends Component
{
    use AuthorizesRequests;

    public int $grupoId;

    public string $search = '';
    public string $mensaje = '';
    public bool $mensajeEsError = false;

    public function mount(int $grupoId): void
    {
        // La autorización real se valida en render() contra el modelo
        $this->grupoId = $grupoId;
    }

    public function updatingSearch(): void
    {
        // Sin paginación: la lista se limita a 15 resultados
    }

    public function inscribir(int $alumnoId): void
    {
        $grupo = Grupo::findOrFail($this->grupoId);
        // Autorización SIEMPRE en servidor
        $this->authorize('update', $grupo);

        $alumno = Alumno::where('activo', true)->findOrFail($alumnoId);

        if ($grupo->alumnos()->count() >= $grupo->capacidad) {
            $this->mensaje = 'El grupo ya alcanzó su capacidad máxima (' . $grupo->capacidad . ' alumnos).';
            $this->mensajeEsError = true;

            return;
        }

        // Un alumno solo puede estar en un grupo por ciclo escolar
        $existente = GrupoAlumno::where('alumno_id', $alumno->id)
            ->where('ciclo_escolar_id', $grupo->ciclo_escolar_id)
            ->where('activo', true)
            ->first();

        if ($existente) {
            if ($existente->grupo_id === $grupo->id) {
                $this->mensaje = 'El alumno ya está inscrito en este grupo.';
            } else {
                $otro = Grupo::find($existente->grupo_id);
                $this->mensaje = 'El alumno ya está inscrito en el grupo '
                    . ($otro?->nombreCompleto ?? '# ' . $existente->grupo_id)
                    . ' en este ciclo escolar.';
            }
            $this->mensajeEsError = true;

            return;
        }

        GrupoAlumno::updateOrCreate(
            ['alumno_id' => $alumno->id, 'ciclo_escolar_id' => $grupo->ciclo_escolar_id],
            ['grupo_id' => $grupo->id, 'fecha_asignacion' => now(), 'activo' => true],
        );

        BitacoraAuditoria::registrar('asignar_alumno', 'grupo', $grupo->id, [
            'alumno_id' => $alumno->id,
            'nia' => $alumno->nia,
        ]);

        $this->mensaje = 'Alumno inscrito en el grupo correctamente.';
        $this->mensajeEsError = false;
        $this->search = '';
    }

    public function quitar(int $alumnoId): void
    {
        $grupo = Grupo::findOrFail($this->grupoId);
        $this->authorize('update', $grupo);

        $pivot = GrupoAlumno::where('grupo_id', $grupo->id)
            ->where('alumno_id', $alumnoId)
            ->where('activo', true)
            ->first();

        if (! $pivot) {
            $this->mensaje = 'El alumno no está inscrito en este grupo.';
            $this->mensajeEsError = true;

            return;
        }

        $pivot->update(['activo' => false]);

        BitacoraAuditoria::registrar('remover_alumno', 'grupo', $grupo->id, [
            'alumno_id' => $alumnoId,
        ]);

        $this->mensaje = 'Alumno dado de baja del grupo.';
        $this->mensajeEsError = false;
    }

    public function render()
    {
        $grupo = Grupo::with(['grado', 'cicloEscolar'])->findOrFail($this->grupoId);
        $this->authorize('view', $grupo);

        $search = trim($this->search);

        $disponibles = Alumno::query()
            ->with('user')
            ->where('activo', true)
            // Sin grupo activo en este ciclo escolar
            ->whereDoesntHave('grupos', fn ($q) => $q
                ->where('ciclo_escolar_id', $grupo->ciclo_escolar_id)
                ->where('activo', true))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nia', 'like', "%{$search}%")
                        ->orWhere('curp', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('nia')
            ->take(15)
            ->get();

        return view('livewire.grupos.asignar-alumnos', [
            'grupo' => $grupo,
            'inscritos' => $grupo->alumnos()->with('user')->get(),
            'disponibles' => $disponibles,
        ]);
    }
}
