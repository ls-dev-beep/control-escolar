<x-layouts.app title="Editar tutor · Control Escolar">

    <x-page-header
        breadcrumb="Tutores / Editar"
        title="Editar tutor"
        subtitle="{{ $tutor->nombreCompleto }} · {{ $tutor->parentesco }}"
    >
        <x-slot:actions>
            <x-button href="{{ route('tutores.index') }}" variant="secondary">Cancelar</x-button>
        </x-slot:actions>
    </x-page-header>

    @if($errors->any())
        <div role="alert" class="mt-8 rounded-[14px] border border-deep bg-mist/40 px-4 py-3 text-[14px] text-deep">
            Revisa los campos marcados: hay {{ $errors->count() }} {{ $errors->count() === 1 ? 'error' : 'errores' }} por corregir.
        </div>
    @endif

    <form method="POST" action="{{ route('tutores.update', $tutor) }}" class="mt-10">
        @csrf
        @method('PUT')

        @include('tutores._form', ['tutor' => $tutor])

        <div class="mt-12 pt-6 border-t border-mist flex items-center gap-4">
            <x-button type="submit" variant="primary">Guardar cambios</x-button>
            <x-button href="{{ route('tutores.index') }}" variant="ghost">Volver</x-button>
        </div>
    </form>

    @php
        $tieneAlumnosActivos = $tutor->alumnos()->where('activo', true)->exists();
    @endphp
    @can('delete', $tutor)
        @unless($tieneAlumnosActivos)
            <form method="POST" action="{{ route('tutores.destroy', $tutor) }}" class="mt-10"
                  onsubmit="return confirm('¿Dar de baja a este tutor? Esta acción queda registrada en la bitácora.')">
                @csrf
                @method('DELETE')
                <x-button type="submit" variant="secondary">Dar de baja</x-button>
            </form>
        @else
            <p class="mt-10 text-[13px] text-mid">
                Tiene alumnos activos vinculados: no puede darse de baja hasta reasignarlos.
            </p>
        @endunless
    @endcan

</x-layouts.app>
