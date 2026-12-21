<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTutorRequest;
use App\Models\BitacoraAuditoria;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class TutorController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Tutor::class);

        // La lista y la búsqueda en vivo las maneja el componente Livewire
        return view('tutores.index');
    }

    public function create()
    {
        $this->authorize('create', Tutor::class);

        return view('tutores.create');
    }

    public function store(StoreTutorRequest $request): RedirectResponse
    {
        $this->authorize('create', Tutor::class);

        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => trim("{$data['nombre']} {$data['apellido_paterno']} {$data['apellido_materno']}"),
                'email' => $data['email'],
                'password' => $data['password'],
                'rol' => 'tutor',
                'telefono' => $data['telefono'],
                'activo' => true,
            ]);

            $tutor = Tutor::create([
                'user_id' => $user->id,
                'nombre' => $data['nombre'],
                'apellido_paterno' => $data['apellido_paterno'],
                'apellido_materno' => $data['apellido_materno'] ?? '',
                'parentesco' => $data['parentesco'],
                'telefono' => $data['telefono'],
                'email' => $data['email'],
                'direccion' => $data['direccion'] ?? null,
                'rfc' => $data['rfc'] ?? null,
                'ocupacion' => $data['ocupacion'] ?? null,
                'activo' => true,
            ]);

            BitacoraAuditoria::registrar('crear', 'tutor', $tutor->id, [
                'nombre' => $tutor->nombreCompleto,
                'email' => $data['email'],
            ]);
        });

        return redirect()->route('tutores.index')->with('success', 'Tutor registrado correctamente.');
    }

    public function edit(Tutor $tutor)
    {
        $this->authorize('update', $tutor);

        $tutor->load('user');

        return view('tutores.edit', compact('tutor'));
    }

    public function update(StoreTutorRequest $request, Tutor $tutor): RedirectResponse
    {
        $this->authorize('update', $tutor);

        $data = $request->validated();

        DB::transaction(function () use ($data, $tutor) {
            $antes = $tutor->only(['nombre', 'apellido_paterno', 'telefono', 'activo']);

            $userData = [
                'name' => trim("{$data['nombre']} {$data['apellido_paterno']} {$data['apellido_materno']}"),
                'email' => $data['email'],
                'telefono' => $data['telefono'],
            ];

            if (! empty($data['password'])) {
                $userData['password'] = $data['password'];
            }

            $tutor->user->update($userData);

            $tutor->update([
                'nombre' => $data['nombre'],
                'apellido_paterno' => $data['apellido_paterno'],
                'apellido_materno' => $data['apellido_materno'] ?? '',
                'parentesco' => $data['parentesco'],
                'telefono' => $data['telefono'],
                'email' => $data['email'],
                'direccion' => $data['direccion'] ?? null,
                'rfc' => $data['rfc'] ?? null,
                'ocupacion' => $data['ocupacion'] ?? null,
            ]);

            BitacoraAuditoria::registrar('editar', 'tutor', $tutor->id, [
                'antes' => $antes,
                'despues' => $tutor->only(['nombre', 'apellido_paterno', 'telefono', 'activo']),
            ]);
        });

        return redirect()->route('tutores.index')->with('success', 'Tutor actualizado correctamente.');
    }

    public function destroy(Tutor $tutor): RedirectResponse
    {
        $this->authorize('delete', $tutor);

        $tieneAlumnosActivos = $tutor->alumnos()->where('activo', true)->exists();

        if ($tieneAlumnosActivos) {
            return redirect()->route('tutores.index')
                ->with('error', 'No se puede dar de baja: tiene alumnos activos vinculados.');
        }

        DB::transaction(function () use ($tutor) {
            $tutor->update(['activo' => false]);
            $tutor->user?->update(['activo' => false]);

            BitacoraAuditoria::registrar('dar_de_baja', 'tutor', $tutor->id, [
                'nombre' => $tutor->nombreCompleto,
            ]);
        });

        return redirect()->route('tutores.index')->with('success', 'Tutor dado de baja correctamente.');
    }
}
