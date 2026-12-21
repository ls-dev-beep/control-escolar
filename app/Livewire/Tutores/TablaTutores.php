<?php

namespace App\Livewire\Tutores;

use App\Models\Tutor;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class TablaTutores extends Component
{
    use AuthorizesRequests, WithPagination;

    #[Url(as: 'q', keep: true)]
    public string $search = '';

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
        $this->authorize('viewAny', Tutor::class);

        $query = Tutor::query()
            ->withCount('alumnos')
            ->where('activo', true);

        $search = trim($this->search);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                    ->orWhere('apellido_paterno', 'like', "%{$search}%")
                    ->orWhere('apellido_materno', 'like', "%{$search}%")
                    ->orWhere('parentesco', 'like', "%{$search}%")
                    ->orWhere('telefono', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return view('livewire.tutores.tabla-tutores', [
            'tutores' => $query->orderBy('apellido_paterno')->paginate(15),
        ]);
    }
}
