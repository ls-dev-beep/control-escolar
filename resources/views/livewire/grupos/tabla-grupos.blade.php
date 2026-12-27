<div class="flex flex-col" wire:loading.class="opacity-60">

    {{-- ── Búsqueda en vivo ── --}}
    <div class="flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[260px]">
            <label for="busqueda-grupos" class="text-[13px] font-medium text-ink">Buscar</label>
            <input
                id="busqueda-grupos"
                type="search"
                placeholder="Escribe para filtrar: grupo, grado o ciclo…"
                wire:model.live.debounce.300ms="search"
                autocomplete="off"
                class="mt-2 w-full h-[50px] rounded-[14px] border border-mid bg-transparent px-4 text-[15px] text-ink placeholder:text-soft/70 focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-deep transition-colors"
            />
            <p class="mt-2 text-[12.5px] text-mid" aria-live="polite">
                Se filtra mientras escribes (300 ms de espera).
            </p>
        </div>

        @if($search !== '')
            <button type="button" wire:click="limpiar" class="text-[14px] text-mid underline underline-offset-2 hover:text-ink pb-4">
                Limpiar
            </button>
        @endif
    </div>

    {{-- ── Tabla ── --}}
    <section class="mt-8" aria-label="Listado de grupos">
        <x-data-table
            :headers="['Grupo', 'Grado', 'Ciclo', 'Ocupación', 'Tutor', 'Estado', '']"
            caption="Listado de grupos"
        >
            @forelse($grupos as $grupo)
                <tr class="border-b border-mist" wire:key="grupo-{{ $grupo->id }}">
                    <td class="py-5 pr-4 text-[15px] text-ink">
                        <a href="{{ route('grupos.edit', $grupo) }}" class="underline underline-offset-2 hover:text-deep">
                            {{ $grupo->nombreCompleto }}
                        </a>
                    </td>
                    <td class="py-5 pr-4 text-[15px] text-ink">
                        {{ $grupo->grado?->nombre }}°
                        <span class="block text-[12.5px] text-mid">{{ $grupo->grado?->nivel_educativo }}</span>
                    </td>
                    <td class="py-5 pr-4 text-[15px] text-ink">{{ $grupo->cicloEscolar?->nombre ?? '—' }}</td>
                    <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">
                        {{ $grupo->ocupados }}/{{ $grupo->capacidad }}
                        @if($grupo->ocupados >= $grupo->capacidad)
                            <span class="block text-[12.5px] text-mid">Completo</span>
                        @endif
                    </td>
                    <td class="py-5 pr-4 text-[15px] text-ink">
                        {{ $grupo->tutorDocente?->user?->name ?? '—' }}
                    </td>
                    <td class="py-5 pr-4">
                        @if($grupo->activo)
                            <x-chip variant="approved">Activo</x-chip>
                        @else
                            <x-chip variant="pending">Baja</x-chip>
                        @endif
                    </td>
                    <td class="py-5 text-right">
                        <a href="{{ route('grupos.edit', $grupo) }}"
                           class="text-[14px] font-medium text-deep underline underline-offset-2 hover:text-ink">
                            Editar
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-10 text-center text-[15px] text-mid">
                        @if($search !== '')
                            No hay grupos que coincidan con “{{ $search }}”.
                        @else
                            Aún no hay grupos registrados.
                        @endif
                    </td>
                </tr>
            @endforelse
        </x-data-table>

        <div class="mt-8" wire:loading.class="opacity-50">
            {{ $grupos->links() }}
        </div>
    </section>

</div>
