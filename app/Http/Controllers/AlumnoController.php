<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlumnoRequest;
use App\Models\Alumno;
use App\Models\BitacoraAuditoria;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AlumnoController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Alumno::class);

        $query = Alumno::query()
            ->with(['user', 'tutor', 'grupoActual.grado'])
            ->where('activo', true);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nia', 'like', "%{$search}%")
                    ->orWhere('curp', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        if ($grupoId = $request->input('grupo')) {
            $query->whereHas('grupos', fn ($q) => $q->where('grupo_id', $grupoId)->where('activo', true));
        }

        $alumnos = $query->paginate(15)->withQueryString();
        $tutores = Tutor::where('activo', true)->orderBy('apellido_paterno')->get();

        return view('alumnos.index', compact('alumnos', 'tutores'));
    }

    public function create()
    {
        $this->authorize('create', Alumno::class);

        $tutores = Tutor::where('activo', true)->orderBy('apellido_paterno')->get();
        $nextNia = Alumno::siguienteNia();

        return view('alumnos.create', compact('tutores', 'nextNia'));
    }

    public function store(StoreAlumnoRequest $request): RedirectResponse
    {
        $this->authorize('create', Alumno::class);

        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'rol' => 'alumno',
                'telefono' => $data['telefono'] ?? null,
                'fecha_nacimiento' => $data['fecha_nacimiento'],
                'activo' => true,
            ]);

            $alumno = Alumno::create([
                'user_id' => $user->id,
                'curp' => $data['curp'],
                'nia' => $data['nia'],
                'sexo' => $data['sexo'],
                'tipo_sangre' => $data['tipo_sangre'] ?? null,
                'alergias' => $data['alergias'] ?? null,
                'direccion' => $data['direccion'] ?? null,
                'municipio' => $data['municipio'] ?? null,
                'estado' => $data['estado'] ?? null,
                'cp' => $data['cp'] ?? null,
                'tutor_id' => $data['tutor_id'],
                'activo' => true,
            ]);

            BitacoraAuditoria::registrar('crear', 'alumno', $alumno->id, [
                'nia' => $alumno->nia,
                'curp' => $alumno->curp,
                'nombre' => $data['name'],
            ]);
        });

        return redirect()->route('alumnos.index')->with('success', 'Alumno registrado correctamente.');
    }

    public function edit(Alumno $alumno)
    {
        $this->authorize('update', $alumno);

        $alumno->load(['user', 'tutor']);
        $tutores = Tutor::where('activo', true)->orderBy('apellido_paterno')->get();

        return view('alumnos.edit', compact('alumno', 'tutores'));
    }

    public function update(StoreAlumnoRequest $request, Alumno $alumno): RedirectResponse
    {
        $this->authorize('update', $alumno);

        $data = $request->validated();

        DB::transaction(function () use ($data, $alumno) {
            $antes = $alumno->only(['curp', 'nia', 'activo']);

            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'telefono' => $data['telefono'] ?? null,
                'fecha_nacimiento' => $data['fecha_nacimiento'],
            ];

            if (! empty($data['password'])) {
                $userData['password'] = $data['password'];
            }

            $alumno->user->update($userData);

            $alumno->update([
                'curp' => $data['curp'],
                'nia' => $data['nia'],
                'sexo' => $data['sexo'],
                'tipo_sangre' => $data['tipo_sangre'] ?? null,
                'alergias' => $data['alergias'] ?? null,
                'direccion' => $data['direccion'] ?? null,
                'municipio' => $data['municipio'] ?? null,
                'estado' => $data['estado'] ?? null,
                'cp' => $data['cp'] ?? null,
                'tutor_id' => $data['tutor_id'],
            ]);

            BitacoraAuditoria::registrar('editar', 'alumno', $alumno->id, [
                'antes' => $antes,
                'despues' => $alumno->only(['curp', 'nia', 'activo']),
            ]);
        });

        return redirect()->route('alumnos.index')->with('success', 'Alumno actualizado correctamente.');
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
