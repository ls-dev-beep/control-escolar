<x-layouts.app title="Editar docente · Control Escolar">

    <x-page-header
        breadcrumb="Docentes / Editar"
        title="Editar docente"
        subtitle="{{ $docente->user->name }} · {{ $docente->especialidad }}"
    >
        <x-slot:actions>
            <x-button href="{{ route('docentes.index') }}" variant="secondary">Ver listado</x-button>
        </x-slot:actions>
    </x-page-header>

    @if(session('success'))
        <div role="status" class="mt-8 rounded-[14px] border border-mid bg-mist/40 px-4 py-3 text-[14px] text-deep">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('docentes.update', $docente) }}" class="mt-8 rounded-[14px] border border-mist bg-white/50 p-6 sm:p-8">
        @csrf
        @method('PUT')

        @include('docentes._form')

        <div class="mt-10 flex flex-wrap items-center justify-between gap-4">
            <x-button href="{{ route('docentes.index') }}" variant="ghost">Cancelar</x-button>
            <x-button type="submit" variant="primary">Guardar cambios</x-button>
        </div>
    </form>

    {{-- ── Baja del docente ── --}}
    @can('delete', $docente)
        <div class="mt-12 border-t border-mist pt-8">
            <form method="POST" action="{{ route('docentes.destroy', $docente) }}"
                  onsubmit="return confirm('¿Dar de baja a este docente? Se desactivará su usuario y quedará registrado en la bitácora.')">
                @csrf
                @method('DELETE')
                <x-button type="submit" variant="secondary">Dar de baja docente</x-button>
            </form>
        </div>
    @endcan

</x-layouts.app>
