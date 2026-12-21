<div class="flex flex-col" wire:loading.class="opacity-60">

    {{-- ── Búsqueda en vivo ── --}}
    <div class="flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[260px]">
            <label for="busqueda-tutores" class="text-[13px] font-medium text-ink">Buscar</label>
            <input
                id="busqueda-tutores"
                type="search"
                placeholder="Escribe para filtrar: nombre, parentesco, teléfono o correo…"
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
    <section class="mt-8" aria-label="Listado de tutores">
        <x-data-table
            :headers="['Nombre', 'Parentesco', 'Teléfono', 'Correo', 'Alumnos', 'Estado', '']"
            caption="Listado de tutores activos"
        >
            @forelse($tutores as $tutor)
                <tr class="border-b border-mist" wire:key="tutor-{{ $tutor->id }}">
                    <td class="py-5 pr-4 text-[15px] text-ink">
                        <a href="{{ route('tutores.edit', $tutor) }}" class="underline underline-offset-2 hover:text-deep">
                            {{ $tutor->nombreCompleto }}
                        </a>
                    </td>
                    <td class="py-5 pr-4 text-[15px] text-ink">{{ $tutor->parentesco }}</td>
                    <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">{{ $tutor->telefono ?: '—' }}</td>
                    <td class="py-5 pr-4 text-[15px] text-mid">{{ $tutor->email ?: '—' }}</td>
                    <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">
                        {{ $tutor->alumnos_count }}
                    </td>
                    <td class="py-5 pr-4">
                        @if($tutor->activo)
                            <x-chip variant="approved">Activo</x-chip>
                        @else
                            <x-chip variant="pending">Baja</x-chip>
                        @endif
                    </td>
                    <td class="py-5 text-right">
                        <a href="{{ route('tutores.edit', $tutor) }}"
                           class="text-[14px] font-medium text-deep underline underline-offset-2 hover:text-ink">
                            Editar
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-10 text-center text-[15px] text-mid">
                        @if($search !== '')
                            No hay tutores que coincidan con “{{ $search }}”.
                        @else
                            Aún no hay tutores registrados.
                        @endif
                    </td>
                </tr>
            @endforelse
        </x-data-table>

        <div class="mt-8" wire:loading.class="opacity-50">
            {{ $tutores->links() }}
        </div>
    </section>

</div>
