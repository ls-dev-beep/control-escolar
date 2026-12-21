<x-layouts.app title="Tutores · Control Escolar">

    <x-page-header
        breadcrumb="Tutores"
        title="Tutores"
        subtitle="Tutores legales vinculados a los alumnos del plantel"
    >
        <x-slot:actions>
            @can('create', App\Models\Tutor::class)
                <x-button href="{{ route('tutores.create') }}" variant="primary">Nuevo tutor</x-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    @if(session('success'))
        <div role="status" class="mt-8 rounded-[14px] border border-mid bg-mist/40 px-4 py-3 text-[14px] text-deep">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div role="alert" class="mt-8 rounded-[14px] border border-deep bg-mist/40 px-4 py-3 text-[14px] text-deep">
            {{ session('error') }}
        </div>
    @endif

    <div class="mt-8">
        <livewire:tutores.tabla-tutores />
    </div>

</x-layouts.app>
