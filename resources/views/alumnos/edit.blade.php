<x-layouts.app title="Editar alumno · Control Escolar">

    <x-page-header
        breadcrumb="Alumnos / Editar"
        title="Editar alumno"
        subtitle="NIA {{ $alumno->nia }} · CURP {{ $alumno->curp }}"
    >
        <x-slot:actions>
            <x-button href="{{ route('alumnos.index') }}" variant="secondary">Cancelar</x-button>
        </x-slot:actions>
    </x-page-header>

    @if($errors->any())
        <div role="alert" class="mt-8 rounded-[14px] border border-deep bg-mist/40 px-4 py-3 text-[14px] text-deep">
            Revisa los campos marcados: hay {{ $errors->count() }} {{ $errors->count() === 1 ? 'error' : 'errores' }} por corregir.
        </div>
    @endif

    <form method="POST" action="{{ route('alumnos.update', $alumno) }}" class="mt-10">
        @csrf
        @method('PUT')

        @include('alumnos._form', ['tutores' => $tutores, 'alumno' => $alumno])

        <div class="mt-12 pt-6 border-t border-mist flex items-center gap-4">
            <x-button type="submit" variant="primary">Guardar cambios</x-button>
            <x-button href="{{ route('alumnos.index') }}" variant="ghost">Volver</x-button>
        </div>
    </form>

    @can('delete', $alumno)
        <form method="POST" action="{{ route('alumnos.destroy', $alumno) }}" class="mt-10"
              onsubmit="return confirm('¿Dar de baja a este alumno? Esta acción queda registrada en la bitácora.')">
            @csrf
            @method('DELETE')
            <x-button type="submit" variant="secondary">Dar de baja</x-button>
        </form>
    @endcan

</x-layouts.app>
