<x-layouts.app title="Docentes · Control Escolar">

    <x-page-header
        breadcrumb="Docentes"
        title="Docentes"
        subtitle="Registro, consulta y gestión del personal docente del plantel"
    >
        <x-slot:actions>
            @can('create', App\Models\Docente::class)
                <x-button href="{{ route('docentes.create') }}" variant="primary">Nuevo docente</x-button>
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

    {{-- ── Búsqueda ── --}}
    <div class="mt-8 flex flex-wrap items-end gap-4">
        <form method="GET" action="{{ route('docentes.index') }}" class="flex-1 min-w-[260px]">
            <label for="busqueda-docentes" class="text-[13px] font-medium text-ink">Buscar</label>
            <input
                id="busqueda-docentes"
                type="search"
                name="q"
                placeholder="Nombre o correo…"
                value="{{ $search }}"
                autocomplete="off"
                class="mt-2 w-full h-[50px] rounded-[14px] border border-mid bg-transparent px-4 text-[15px] text-ink placeholder:text-soft/70 focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-deep transition-colors"
            />
        </form>

        @if($search !== '')
            <a href="{{ route('docentes.index') }}"
               class="text-[14px] text-mid underline underline-offset-2 hover:text-ink pb-4">
                Limpiar
            </a>
        @endif
    </div>

    {{-- ── Tabla ── --}}
    <section class="mt-8" aria-label="Listado de docentes">
        <x-data-table
            :headers="['Nombre', 'Correo', 'Especialidad', 'Ingreso', 'Estado', 'Acciones']"
            caption="Listado de docentes"
        >
            @forelse($docentes as $docente)
                <tr class="border-b border-mist">
                    <td class="py-5 pr-4 text-[15px] text-ink">
                        @can('view', $docente)
                            <a href="{{ route('docentes.edit', $docente) }}"
                               class="underline underline-offset-2 hover:text-deep">
                                {{ $docente->user->name }}
                            </a>
                        @else
                            {{ $docente->user->name }}
                        @endcan
                        <span class="block text-[12.5px] text-mid">
                            {{ $docente->user->email }}
                        </span>
                    </td>
                    <td class="py-5 pr-4 text-[15px] text-ink">{{ $docente->especialidad }}</td>
                    <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">
                        {{ $docente->fecha_ingreso?->format('d/m/Y') }}
                    </td>
                    <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">
                        {{ $docente->user->email }}
                    </td>
                    <td class="py-5 pr-4">
                        @if($docente->activo)
                            <x-chip variant="approved">Activo</x-chip>
                        @else
                            <x-chip variant="pending">Baja</x-chip>
                        @endif
                    </td>
                    <td class="py-5 text-right whitespace-nowrap">
                        <a href="{{ route('docentes.edit', $docente) }}"
                           class="text-[14px] font-medium text-deep underline underline-offset-2 hover:text-ink mr-4">
                            Editar
                        </a>
                        @can('delete', $docente)
                            <form method="POST" action="{{ route('docentes.destroy', $docente) }}"
                                  onsubmit="return confirm('¿Dar de baja a este docente? Esta acción queda registrada en la bitácora.')"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <x-button type="submit" variant="secondary" size="sm">Baja</x-button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-10 text-center text-[15px] text-mid">
                        @if($search !== '')
                            No hay docentes que coincidan con “{{ $search }}”.
                        @else
                            Aún no hay docentes registrados.
                        @endif
                    </td>
                </tr>
            @endforelse
        </x-data-table>

        <div class="mt-8">
            {{ $docentes->links() }}
        </div>
    </section>

</x-layouts.app>
