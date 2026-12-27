<x-layouts.app title="Grupos y ciclos · Control Escolar">

    <x-page-header
        breadcrumb="Grupos"
        title="Grupos y ciclos escolares"
        subtitle="Ciclos escolares, grupos del plantel e inscripción de alumnos por ciclo"
    >
        <x-slot:actions>
            @can('create', App\Models\Grupo::class)
                <x-button href="{{ route('grupos.create') }}" variant="primary">Nuevo grupo</x-button>
            @endcan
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

    {{-- ── Pestañas ── --}}
    <nav class="mt-6 flex gap-2" aria-label="Secciones de grupos">
        <a href="{{ route('grupos.index') }}"
           @if($tab === 'grupos') aria-current="page" @endif
           class="inline-flex items-center rounded-full border px-4 h-9 text-[13px] font-medium transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-deep
                  {{ $tab === 'grupos' ? 'bg-deep text-paper border-deep' : 'border-mid text-deep hover:bg-mist/40' }}">
            Grupos
        </a>
        <a href="{{ route('grupos.index', ['tab' => 'ciclos']) }}"
           @if($tab === 'ciclos') aria-current="page" @endif
           class="inline-flex items-center rounded-full border px-4 h-9 text-[13px] font-medium transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-deep
                  {{ $tab === 'ciclos' ? 'bg-deep text-paper border-deep' : 'border-mid text-deep hover:bg-mist/40' }}">
            Ciclos escolares
        </a>
    </nav>

    <div class="mt-8">
        @if($tab === 'ciclos')
            <livewire:ciclos.tabla-ciclos />
        @else
            <livewire:grupos.tabla-grupos />
        @endif
    </div>

</x-layouts.app>
