<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\BitacoraAuditoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class AlumnoController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Alumno::class);

        // La lista y la búsqueda en vivo las maneja el componente Livewire
        // App\Livewire\Alumnos\TablaAlumnos (que también valida la política).
        return view('alumnos.index');
    }

    /**
     * Alta: wizard de inscripción de 3 pasos.
     * El componente Livewire valida y guarda en cada paso.
     */
    public function create()
    {
        $this->authorize('create', Alumno::class);

        return view('alumnos.create');
    }

    /**
     * Edición: mismo wizard, precargado con los datos del alumno.
     */
    public function edit(Alumno $alumno)
    {
        $this->authorize('update', $alumno);

        $alumno->load(['user', 'contacto']);

        return view('alumnos.edit', ['alumno' => $alumno]);
    }

    public function destroy(Alumno $alumno): RedirectResponse
    {
        $this->authorize('delete', $alumno);

        DB::transaction(function () use ($alumno) {
            $alumno->update(['activo' => false, 'fecha_baja' => now(), 'motivo_baja' => 'Baja del sistema']);
            $alumno->user->update(['activo' => false]);

            BitacoraAuditoria::registrar('dar_de_baja', 'alumno', $alumno->id, [
                'nia' => $alumno->nia,
            ]);
        });

        return redirect()->route('alumnos.index')->with('success', 'Alumno dado de baja correctamente.');
    }
}
