<div class="flex flex-col">

    @if($mensaje)
        <div role="{{ $mensajeEsError ? 'alert' : 'status' }}"
             class="mb-6 rounded-[14px] border {{ $mensajeEsError ? 'border-deep bg-mist/60' : 'border-mid bg-mist/40' }} px-4 py-3 text-[14px] {{ $mensajeEsError ? 'text-ink' : 'text-deep' }}">
            {{ $mensaje }}
        </div>
    @endif

    {{-- ── Formulario en línea (alta / edición) ── --}}
    @if($mostrandoForm)
        <form wire:submit.prevent="guardar"
              class="mb-8 rounded-[14px] border border-mist bg-white/50 p-6 sm:p-8"
              aria-label="{{ $editandoId ? 'Editar ciclo escolar' : 'Nuevo ciclo escolar' }}">
            <h3 class="font-serif text-[26px] text-ink mb-6">
                {{ $editandoId ? 'Editar ciclo escolar' : 'Nuevo ciclo escolar' }}
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-input
                    label="Nombre" name="nombre" wire:model="nombre" :value="$nombre"
                    placeholder="Ej. 2026-2027" required
                    :error="$errors->first('nombre')"
                    class="md:col-span-2"
                />

                <x-input
                    label="Fecha de inicio" name="fechaInicio" type="date"
                    wire:model="fechaInicio" :value="$fechaInicio"
                    required :error="$errors->first('fechaInicio')"
                />

                <x-input
                    label="Fecha de fin" name="fechaFin" type="date"
                    wire:model="fechaFin" :value="$fechaFin"
                    required :error="$errors->first('fechaFin')"
                />

                <div class="flex items-end pb-3 md:col-span-2">
                    <label class="flex items-center gap-3 text-[15px] text-ink cursor-pointer">
                        <input type="checkbox" wire:model.live="activo" class="h-5 w-5 rounded border-mid accent-deep" />
                        Marcar como ciclo vigente (único a la vez)
                    </label>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
                <x-button type="button" variant="ghost" wire:click="cancelar">Cancelar</x-button>
                <x-button type="submit" variant="primary" wire:loading.attr="disabled" wire:loading.class="opacity-60">
                    {{ $editandoId ? 'Guardar cambios' : 'Crear ciclo' }}
                </x-button>
            </div>
        </form>
    @else
        <div class="mb-6 flex justify-end">
            <x-button type="button" variant="primary" wire:click="nuevo">Nuevo ciclo escolar</x-button>
        </div>
    @endif

    {{-- ── Tabla ── --}}
    <section aria-label="Listado de ciclos escolares">
        <x-data-table
            :headers="['Ciclo', 'Inicio', 'Fin', 'Grupos', 'Estado', 'Acciones']"
            caption="Listado de ciclos escolares"
        >
            @forelse($ciclos as $ciclo)
                <tr class="border-b border-mist" wire:key="ciclo-{{ $ciclo->id }}">
                    <td class="py-5 pr-4 text-[15px] text-ink">{{ $ciclo->nombre }}</td>
                    <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">{{ $ciclo->fecha_inicio->format('d/m/Y') }}</td>
                    <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">{{ $ciclo->fecha_fin->format('d/m/Y') }}</td>
                    <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">{{ $ciclo->grupos_count }}</td>
                    <td class="py-5 pr-4">
                        @if($ciclo->activo)
                            <x-chip variant="approved">Vigente</x-chip>
                        @else
                            <x-chip variant="pending">Cerrado</x-chip>
                        @endif
                    </td>
                    <td class="py-5 text-right whitespace-nowrap">
                        <button type="button" wire:click="editar({{ $ciclo->id }})"
                                class="text-[14px] font-medium text-deep underline underline-offset-2 hover:text-ink mr-4">
                            Editar
                        </button>
                        @can('delete', $ciclo)
                            <button type="button" wire:click="eliminar({{ $ciclo->id }})"
                                    onclick="return confirm('¿Eliminar el ciclo {{ $ciclo->nombre }}? Esta acción queda registrada en la bitácora.')"
                                    class="text-[14px] font-medium text-mid underline underline-offset-2 hover:text-ink">
                                Eliminar
                            </button>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-10 text-center text-[15px] text-mid">
                        Aún no hay ciclos escolares registrados.
                    </td>
                </tr>
            @endforelse
        </x-data-table>
    </section>

</div>
