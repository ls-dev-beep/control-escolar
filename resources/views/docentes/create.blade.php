<x-layouts.app title="Nuevo docente · Control Escolar">

    <x-page-header
        breadcrumb="Docentes / Nuevo"
        title="Nuevo docente"
        subtitle="Registra un docente y su usuario institucional"
    >
        <x-slot:actions>
            <x-button href="{{ route('docentes.index') }}" variant="secondary">Ver listado</x-button>
        </x-slot:actions>
    </x-page-header>

    <form method="POST" action="{{ route('docentes.store') }}" class="mt-8 rounded-[14px] border border-mist bg-white/50 p-6 sm:p-8">
        @csrf

        @include('docentes._form')

        <div class="mt-10 flex flex-wrap items-center justify-between gap-4">
            <x-button href="{{ route('docentes.index') }}" variant="ghost">Cancelar</x-button>
            <x-button type="submit" variant="primary">Crear docente</x-button>
        </div>
    </form>

</x-layouts.app>
