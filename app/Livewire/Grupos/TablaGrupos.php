<?php

namespace App\Livewire\Grupos;

use App\Models\Grupo;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class TablaGrupos extends Component
{
    use AuthorizesRequests, WithPagination;

    #[Url(as: 'q', keep: true)]
    public string $search = '';

    protected $listeners = ['grupoActualizado' => '$refresh'];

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
        // Autorización SIEMPRE en servidor
        $this->authorize('viewAny', Grupo::class);

        $query = Grupo::query()
            ->with(['grado', 'cicloEscolar', 'tutorDocente.user'])
            ->withCount(['alumnos as ocupados']);

        $search = trim($this->search);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nombre_grupo', 'like', "%{$search}%")
                    ->orWhereHas('grado', fn ($g) => $g->where('nombre', 'like', "%{$search}%"))
                    ->orWhereHas('cicloEscolar', fn ($c) => $c->where('nombre', 'like', "%{$search}%"));
            });
        }

        $grados = $query->orderByDesc('ciclo_escolar_id')->orderBy('grado_id')->orderBy('nombre_grupo')->paginate(15);

        return view('livewire.grupos.tabla-grupos', ['grupos' => $grados]);
    }
}
