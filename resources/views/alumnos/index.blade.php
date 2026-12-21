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

    {{-- ── Búsqueda y filtros ── --}}
    <form method="GET" action="{{ route('alumnos.index') }}" class="mt-8 flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[260px]">
            <x-input
                label="Buscar"
                name="search"
                type="search"
                placeholder="Nombre, NIA o CURP…"
                :value="request('search')"
            />
        </div>
        <x-button type="submit" variant="secondary">Buscar</x-button>
        @if(request('search'))
            <a href="{{ route('alumnos.index') }}" class="text-[14px] text-mid underline underline-offset-2 hover:text-ink pb-4">
                Limpiar
            </a>
        @endif
    </form>

    {{-- ── Tabla ── --}}
    <section class="mt-10" aria-label="Listado de alumnos">
        <x-data-table
            :headers="['NIA', 'Nombre', 'CURP', 'Grupo', 'Tutor', 'Estado', '']"
            caption="Listado de alumnos activos"
        >
            @forelse($alumnos as $alumno)
                <tr class="border-b border-mist">
                    <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">{{ $alumno->nia }}</td>
                    <td class="py-5 pr-4 text-[15px] text-ink">
                        <a href="{{ route('alumnos.edit', $alumno) }}" class="underline underline-offset-2 hover:text-deep">
                            {{ $alumno->user->name }}
                        </a>
                    </td>
                    <td class="py-5 pr-4 text-[15px] text-mid font-mono text-[13px]">{{ $alumno->curp }}</td>
                    <td class="py-5 pr-4 text-[15px] text-ink">
                        {{ $alumno->grupoActual?->nombreCompleto ?? '—' }}
                    </td>
                    <td class="py-5 pr-4 text-[15px] text-ink">{{ $alumno->tutor?->nombreCompleto ?? '—' }}</td>
                    <td class="py-5 pr-4">
                        @if($alumno->activo)
                            <x-chip variant="approved">Activo</x-chip>
                        @else
                            <x-chip variant="pending">Baja</x-chip>
                        @endif
                    </td>
                    <td class="py-5 text-right">
                        <a href="{{ route('alumnos.edit', $alumno) }}"
                           class="text-[14px] font-medium text-deep underline underline-offset-2 hover:text-ink">
                            Editar
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-10 text-center text-[15px] text-mid">
                        No se encontraron alumnos{{ request('search') ? ' con esa búsqueda.' : '.' }}
                    </td>
                </tr>
            @endforelse
        </x-data-table>

        <div class="mt-8">
            {{ $alumnos->links() }}
        </div>
    </section>

</x-layouts.app>
