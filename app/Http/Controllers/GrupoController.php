<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGrupoRequest;
use App\Models\BitacoraAuditoria;
use App\Models\CicloEscolar;
use App\Models\Docente;
use App\Models\Grado;
use App\Models\Grupo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GrupoController extends Controller
{
    /** Pestañas: grupos (por defecto) o ciclos escolares. */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Grupo::class);

        $tab = $request->query('tab') === 'ciclos' ? 'ciclos' : 'grupos';

        return view('grupos.index', compact('tab'));
    }

    public function create()
    {
        $this->authorize('create', Grupo::class);

        return view('grupos.create', $this->datosForm());
    }

    public function store(StoreGrupoRequest $request): RedirectResponse
    {
        $this->authorize('create', Grupo::class);

        $data = $request->validated();
        $data['activo'] = $request->boolean('activo', true);

        $grupo = Grupo::create($data);

        BitacoraAuditoria::registrar('crear', 'grupo', $grupo->id, [
            'nombre' => $grupo->nombre_grupo,
            'grado_id' => $grupo->grado_id,
            'ciclo_escolar_id' => $grupo->ciclo_escolar_id,
            'capacidad' => $grupo->capacidad,
        ]);

        return redirect()->route('grupos.index')->with('success', 'Grupo creado correctamente.');
    }

    public function edit(Grupo $grupo)
    {
        $this->authorize('update', $grupo);

        $grupo->load(['grado', 'cicloEscolar', 'tutorDocente.user']);

        return view('grupos.edit', ['grupo' => $grupo] + $this->datosForm());
    }

    public function update(StoreGrupoRequest $request, Grupo $grupo): RedirectResponse
    {
        $this->authorize('update', $grupo);

        $data = $request->validated();
        $data['activo'] = $request->boolean('activo', true);

        DB::transaction(function () use ($data, $grupo) {
            $antes = $grupo->only(['nombre_grupo', 'capacidad', 'activo']);
            $grupo->update($data);

            BitacoraAuditoria::registrar('editar', 'grupo', $grupo->id, [
                'antes' => $antes,
                'despues' => $grupo->only(['nombre_grupo', 'capacidad', 'activo']),
            ]);
        });

        return redirect()->route('grupos.index')->with('success', 'Grupo actualizado correctamente.');
    }

    public function destroy(Grupo $grupo): RedirectResponse
    {
        $this->authorize('delete', $grupo);

        if ($grupo->alumnos()->exists()) {
            return redirect()
                ->route('grupos.edit', $grupo)
                ->with('error', 'No se puede dar de baja: hay alumnos inscritos en este grupo.');
        }

        DB::transaction(function () use ($grupo) {
            $grupo->update(['activo' => false]);

            BitacoraAuditoria::registrar('dar_de_baja', 'grupo', $grupo->id, [
                'nombre' => $grupo->nombre_grupo,
            ]);
        });

        return redirect()->route('grupos.index')->with('success', 'Grupo dado de baja correctamente.');
    }

    /** Datos compartidos por los formularios de alta y edición. */
    private function datosForm(): array
    {
        return [
            'grados' => Grado::orderBy('orden')->get(),
            'ciclos' => CicloEscolar::orderByDesc('fecha_inicio')->get(),
            'cicloVigente' => CicloEscolar::vigente()?->id,
            'docentes' => Docente::where('activo', true)->with('user')->get(),
        ];
    }
}
