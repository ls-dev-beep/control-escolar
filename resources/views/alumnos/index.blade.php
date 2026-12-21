<x-layouts.app title="Alumnos · Control Escolar">

    <x-page-header
        breadcrumb="Alumnos"
        title="Alumnos"
        subtitle="Registro y consulta de alumnos activos del plantel"
    >
        <x-slot:actions>
            @can('create', App\Models\Alumno::class)
                <x-button href="{{ route('alumnos.create') }}" variant="primary">Nuevo alumno</x-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    @if(session('success'))
        <div role="status" class="mt-8 rounded-[14px] border border-mid bg-mist/40 px-4 py-3 text-[14px] text-deep">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-8">
        <livewire:alumnos.tabla-alumnos />
    </div>

</x-layouts.app>
