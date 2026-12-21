<div class="flex flex-col" wire:loading.class="opacity-60">

    {{-- ── Búsqueda en vivo ── --}}
    <div class="flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[260px]">
            <label for="busqueda-alumnos" class="text-[13px] font-medium text-ink">Buscar</label>
            <input
                id="busqueda-alumnos"
                type="search"
                placeholder="Escribe para filtrar: nombre, NIA o CURP…"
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
    <section class="mt-8" aria-label="Listado de alumnos">
        <x-data-table
            :headers="['NIA', 'Nombre', 'CURP', 'Grupo', 'Contacto', 'Estado', '']"
            caption="Listado de alumnos activos"
        >
            @forelse($alumnos as $alumno)
                <tr class="border-b border-mist" wire:key="alumno-{{ $alumno->id }}">
                    <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">{{ $alumno->nia }}</td>
                    <td class="py-5 pr-4 text-[15px] text-ink">
                        <a href="{{ route('alumnos.edit', $alumno) }}" class="underline underline-offset-2 hover:text-deep">
                            {{ $alumno->user->name }}
                        </a>
                    </td>
                    <td class="py-5 pr-4 text-mid font-mono text-[13px]">{{ $alumno->curp }}</td>
                    <td class="py-5 pr-4 text-[15px] text-ink">
                        {{ $alumno->grupoActual?->nombreCompleto ?? '—' }}
                    </td>
                    <td class="py-5 pr-4 text-[15px] text-ink">
                        @if($alumno->contacto)
                            {{ $alumno->contacto->nombre }}
                            <span class="block text-[12.5px] text-mid tabular-nums">{{ $alumno->contacto->telefono }}</span>
                        @else
                            —
                        @endif
                    </td>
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
                        @if($search !== '')
                            No hay alumnos que coincidan con “{{ $search }}”.
                        @else
                            Aún no hay alumnos registrados.
                        @endif
                    </td>
                </tr>
            @endforelse
        </x-data-table>

        <div class="mt-8" wire:loading.class="opacity-50">
            {{ $alumnos->links() }}
        </div>
    </section>

</div>
