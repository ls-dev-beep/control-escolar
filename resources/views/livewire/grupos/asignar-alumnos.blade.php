<div class="flex flex-col">

    {{-- ── Estado del grupo ── --}}
    <div class="flex flex-wrap items-center gap-4">
        <p class="text-[15px] text-ink">
            Ocupación:
            <span class="font-medium tabular-nums">{{ $inscritos->count() }} de {{ $grupo->capacidad }} alumnos</span>
        </p>
        <x-progress-bar
            label="Ocupación"
            :percent="$grupo->capacidad > 0 ? round(($inscritos->count() / $grupo->capacidad) * 100) : 0"
        />
    </div>

    @if($mensaje)
        <div role="{{ $mensajeEsError ? 'alert' : 'status' }}"
             class="mt-4 rounded-[14px] border {{ $mensajeEsError ? 'border-deep bg-mist/60' : 'border-mid bg-mist/40' }} px-4 py-3 text-[14px] {{ $mensajeEsError ? 'text-ink' : 'text-deep' }}">
            {{ $mensaje }}
        </div>
    @endif

    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-8">

        {{-- ── Disponibles para inscribir ── --}}
        <section aria-label="Alumnos disponibles">
            <h3 class="text-[13px] font-medium uppercase tracking-wider text-mid">Disponibles para inscribir</h3>

            <label for="busqueda-alumnos-grupo" class="sr-only">Buscar alumno</label>
            <input
                id="busqueda-alumnos-grupo"
                type="search"
                placeholder="Buscar por nombre, NIA o CURP…"
                wire:model.live.debounce.300ms="search"
                autocomplete="off"
                class="mt-3 w-full h-[50px] rounded-[14px] border border-mid bg-transparent px-4 text-[15px] text-ink placeholder:text-soft/70 focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-deep transition-colors"
            />

            <ul class="mt-4 flex flex-col gap-3" aria-live="polite">
                @forelse($disponibles as $alumno)
                    <li wire:key="disp-{{ $alumno->id }}"
                        class="flex items-center justify-between gap-4 rounded-[14px] border border-mist px-4 py-3">
                        <span class="flex flex-col">
                            <span class="text-[15px] text-ink">{{ $alumno->user?->name }}</span>
                            <span class="text-[12.5px] text-mid tabular-nums">NIA {{ $alumno->nia }}</span>
                        </span>
                        <button type="button" wire:click="inscribir({{ $alumno->id }})"
                                wire:loading.attr="disabled"
                                class="shrink-0 rounded-full border border-deep px-4 h-9 text-[13px] font-medium text-deep transition-colors duration-150 hover:bg-mist/40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-deep">
                            Inscribir
                        </button>
                    </li>
                @empty
                    <li class="rounded-[14px] border border-dashed border-mid px-4 py-6 text-center text-[14px] text-mid">
                        @if($search !== '')
                            No hay alumnos que coincidan con “{{ $search }}”.
                        @else
                            No hay alumnos disponibles para este ciclo (todos ya están inscritos en otro grupo).
                        @endif
                    </li>
                @endforelse
            </ul>
        </section>

        {{-- ── Inscritos en el grupo ── --}}
        <section aria-label="Alumnos inscritos">
            <h3 class="text-[13px] font-medium uppercase tracking-wider text-mid">Inscritos en el grupo</h3>

            <ul class="mt-3 flex flex-col gap-3">
                @forelse($inscritos as $alumno)
                    <li wire:key="insc-{{ $alumno->id }}"
                        class="flex items-center justify-between gap-4 rounded-[14px] border border-mist bg-mist/20 px-4 py-3">
                        <span class="flex flex-col">
                            <span class="text-[15px] text-ink">{{ $alumno->user?->name }}</span>
                            <span class="text-[12.5px] text-mid tabular-nums">NIA {{ $alumno->nia }}</span>
                        </span>
                        <button type="button" wire:click="quitar({{ $alumno->id }})"
                                wire:loading.attr="disabled"
                                onclick="return confirm('¿Quitar a este alumno del grupo?')"
                                class="shrink-0 rounded-full border border-mid px-4 h-9 text-[13px] font-medium text-deep transition-colors duration-150 hover:bg-mist/40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-deep">
                            Quitar
                        </button>
                    </li>
                @empty
                    <li class="rounded-[14px] border border-dashed border-mid px-4 py-6 text-center text-[14px] text-mid">
                        Aún no hay alumnos inscritos en este grupo.
                    </li>
                @endforelse
            </ul>
        </section>

    </div>
</div>
