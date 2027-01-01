<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocenteRequest;
use App\Models\BitacoraAuditoria;
use App\Models\Docente;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DocenteController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Docente::class);

        $search = trim($request->query('q'));

        $docentes = Docente::query()
            ->with('user')
            ->when($search !== '', fn ($q) => $q
                ->whereHas('user', fn ($u) => $u
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->appends($request->only('q'));

        return view('docentes.index', compact('docentes', 'search'));
    }

    public function create()
    {
        $this->authorize('create', Docente::class);

        return view('docentes.create');
    }

    public function store(StoreDocenteRequest $request): RedirectResponse
    {
        $this->authorize('create', Docente::class);

        $validated = $request->validated();
        $activo = $request->boolean('activo', true);

        $docente = DB::transaction(function () use ($validated, $activo) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'rol' => 'docente',
                'activo' => true,
            ]);

            return Docente::create([
                'user_id' => $user->id,
                'rfc' => strtoupper(trim($validated['rfc'])),
                'cedula_profesional' => trim($validated['cedula_profesional']),
                'especialidad' => $validated['especialidad'],
                'fecha_ingreso' => $validated['fecha_ingreso'],
                'activo' => $activo,
            ]);
        });

        BitacoraAuditoria::registrar('crear', 'docente', $docente->id, [
            'name' => $docente->user->name,
            'email' => $docente->user->email,
            'especialidad' => $docente->especialidad,
        ]);

        return redirect()->route('docentes.index')
            ->with('success', 'Docente creado correctamente.');
    }

    public function edit(Docente $docente)
    {
        $this->authorize('update', $docente);

        $docente->load('user');

        return view('docentes.edit', compact('docente'));
    }

    public function update(StoreDocenteRequest $request, Docente $docente): RedirectResponse
    {
        $this->authorize('update', $docente);

        $validated = $request->validated();
        $activo = $request->boolean('activo', true);

        DB::transaction(function () use ($docente, $validated, $activo) {
            $antes = [
                'name' => $docente->user->name,
                'email' => $docente->user->email,
                'rfc' => $docente->rfc,
                'especialidad' => $docente->especialidad,
                'activo' => $docente->activo,
            ];

            $docente->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            if (! empty($validated['password'])) {
                $docente->user->update(['password' => Hash::make($validated['password'])]);
            }

            $docente->update([
                'rfc' => strtoupper(trim($validated['rfc'])),
                'cedula_profesional' => trim($validated['cedula_profesional']),
                'especialidad' => $validated['especialidad'],
                'fecha_ingreso' => $validated['fecha_ingreso'],
                'activo' => $request->boolean('activo', true),
            ]);

            BitacoraAuditoria::registrar('editar', 'docente', $docente->id, [
                'antes' => $antes,
                'despues' => [
                    'name' => $docente->user->name,
                    'email' => $docente->user->email,
                    'rfc' => $docente->rfc,
                    'especialidad' => $docente->especialidad,
                    'activo' => $docente->activo,
                ],
            ]);
        });

        return redirect()->route('docentes.index')
            ->with('success', 'Docente actualizado correctamente.');
    }

    public function destroy(Docente $docente): RedirectResponse
    {
        $this->authorize('delete', $docente);

        $user = $docente->user;

        DB::transaction(function () use ($docente, $user) {
            $docente->delete(); // soft delete

            if ($user) {
                $user->update(['activo' => false]);
            }

            BitacoraAuditoria::registrar('dar_de_baja', 'docente', $docente->id, [
                'name' => $user?->name,
                'email' => $user?->email,
            ]);
        });

        return redirect()->route('docentes.index')
            ->with('success', 'Docente dado de baja correctamente.');
    }
}
