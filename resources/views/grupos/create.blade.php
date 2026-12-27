<x-layouts.app title="Nuevo grupo · Control Escolar">

    <x-page-header
        breadcrumb="Grupos / Nuevo"
        title="Nuevo grupo"
        subtitle="Crea un grupo asignándole un grado y un ciclo escolar"
    >
        <x-slot:actions>
            <x-button href="{{ route('grupos.index') }}" variant="secondary">Ver listado</x-button>
        </x-slot:actions>
    </x-page-header>

    <form method="POST" action="{{ route('grupos.store') }}" class="mt-8 rounded-[14px] border border-mist bg-white/50 p-6 sm:p-8">
        @csrf

        @include('grupos._form')

        <div class="mt-10 flex flex-wrap items-center justify-between gap-4">
            <x-button href="{{ route('grupos.index') }}" variant="ghost">Cancelar</x-button>
            <x-button type="submit" variant="primary">Crear grupo</x-button>
        </div>
    </form>

</x-layouts.app>
