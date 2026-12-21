<?php

namespace App\Livewire\Alumnos;

use App\Models\Alumno;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class TablaAlumnos extends Component
{
    use AuthorizesRequests, WithPagination;

    #[Url(as: 'q', keep: true)]
    public string $search = '';

    protected $listeners = ['alumnoActualizado' => '$refresh'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function limpiar(): void
    {
        $this->search = '';
        $this->resetPage();
    }

    public function render()
    {
        // Se valida en servidor: aunque alguien invoque el componente, aplica la política
        $this->authorize('viewAny', Alumno::class);

        $query = Alumno::query()
            ->with(['user', 'tutor', 'grupoActual.grado'])
            ->where('activo', true);

        // Un tutor solo ve a sus propios alumnos (filtrado en servidor)
        if (auth()->user()->esTutor()) {
            $query->where('tutor_id', auth()->user()->tutor?->id);
        }

        $search = trim($this->search);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nia', 'like', "%{$search}%")
                    ->orWhere('curp', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        return view('livewire.alumnos.tabla-alumnos', [
            'alumnos' => $query->paginate(15),
        ]);
    }
}
