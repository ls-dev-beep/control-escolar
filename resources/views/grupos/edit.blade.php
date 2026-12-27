<x-layouts.app title="Editar grupo · Control Escolar">

    <x-page-header
        breadcrumb="Grupos / Editar"
        title="Editar grupo"
        subtitle="{{ $grupo->nombreCompleto }} · {{ $grupo->cicloEscolar?->nombre }}"
    >
        <x-slot:actions>
            <x-button href="{{ route('grupos.index') }}" variant="secondary">Ver listado</x-button>
        </x-slot:actions>
    </x-page-header>

    @if(session('success'))
        <div role="status" class="mt-8 rounded-[14px] border border-mid bg-mist/40 px-4 py-3 text-[14px] text-deep">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div role="alert" class="mt-8 rounded-[14px] border border-deep bg-mist/60 px-4 py-3 text-[14px] text-ink">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('grupos.update', $grupo) }}" class="mt-8 rounded-[14px] border border-mist bg-white/50 p-6 sm:p-8">
        @csrf
        @method('PUT')

        @include('grupos._form')

        <div class="mt-10 flex flex-wrap items-center justify-between gap-4">
            <x-button href="{{ route('grupos.index') }}" variant="ghost">Cancelar</x-button>
            <x-button type="submit" variant="primary">Guardar cambios</x-button>
        </div>
    </form>

    {{-- ── Alumnos inscritos en el grupo ── --}}
    <section class="mt-12" aria-label="Alumnos del grupo">
        <h2 class="font-serif text-[26px] text-ink">Alumnos del grupo</h2>
        <p class="mt-1 text-[15px] text-mid">
            Inscripción de alumnos en este grupo para el ciclo {{ $grupo->cicloEscolar?->nombre }}.
        </p>

        <div class="mt-6">
            <livewire:grupos.asignar-alumnos :grupoId="$grupo->id" />
        </div>
    </section>

    {{-- ── Baja del grupo ── --}}
    @can('delete', $grupo)
        <div class="mt-12 border-t border-mist pt-8">
            <form method="POST" action="{{ route('grupos.destroy', $grupo) }}"
                  onsubmit="return confirm('¿Dar de baja este grupo? Esta acción queda registrada en la bitácora.')">
                @csrf
                @method('DELETE')
                <x-button type="submit" variant="secondary">Dar de baja grupo</x-button>
            </form>
        </div>
    @endcan

</x-layouts.app>
