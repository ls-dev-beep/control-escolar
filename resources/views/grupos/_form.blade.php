@php
    $grupo = $grupo ?? null;
    $grados = $grados ?? collect();
    $ciclos = $ciclos ?? collect();
    $docentes = $docentes ?? collect();
    $cicloVigente = $cicloVigente ?? null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <x-select
        label="Grado" name="grado_id" required
        :options="$grados->mapWithKeys(fn ($g) => [$g->id => $g->nombre . '° · ' . $g->nivel_educativo])"
        :selected="old('grado_id', $grupo?->grado_id)"
        :error="$errors->first('grado_id')"
        placeholder="Selecciona el grado…"
    />

    <x-select
        label="Ciclo escolar" name="ciclo_escolar_id" required
        :options="$ciclos->mapWithKeys(fn ($c) => [$c->id => $c->nombre . ($c->activo ? ' (vigente)' : '')])"
        :selected="old('ciclo_escolar_id', $grupo?->ciclo_escolar_id ?? $cicloVigente)"
        :error="$errors->first('ciclo_escolar_id')"
        placeholder="Selecciona el ciclo…"
    />

    <x-input
        label="Nombre del grupo" name="nombre_grupo"
        value="{{ old('nombre_grupo', $grupo?->nombre_grupo) }}"
        placeholder="Ej. A, B, C…" required
        :error="$errors->first('nombre_grupo')"
    >
        <x-slot:hint>Debe ser único dentro del grado y ciclo elegidos.</x-slot:hint>
    </x-input>

    <x-input
        label="Capacidad" name="capacidad" type="number"
        value="{{ old('capacidad', $grupo?->capacidad ?? 40) }}"
        min="1" max="80" required
        :error="$errors->first('capacidad')"
    >
        <x-slot:hint>Máximo de alumnos que caben en el grupo.</x-slot:hint>
    </x-input>

    @if($docentes->isNotEmpty())
        <x-select
            label="Tutor del grupo (docente)" name="tutor_docente_id"
            :options="$docentes->mapWithKeys(fn ($d) => [$d->id => $d->user?->name ?? 'Docente #' . $d->id])"
            :selected="old('tutor_docente_id', $grupo?->tutor_docente_id)"
            :error="$errors->first('tutor_docente_id')"
            placeholder="Opcional…"
        >
            <x-slot:hint>Opcional. Se podrá asignar también desde el módulo de Docentes.</x-slot:hint>
        </x-select>
    @endif

    <div class="flex items-end pb-3">
        <label class="flex items-center gap-3 text-[15px] text-ink cursor-pointer">
            <input
                type="checkbox" name="activo" value="1"
                {{ old('activo', $grupo?->activo ?? true) ? 'checked' : '' }}
                class="h-5 w-5 rounded border-mid accent-deep"
            />
            Grupo activo
        </label>
    </div>
</div>
