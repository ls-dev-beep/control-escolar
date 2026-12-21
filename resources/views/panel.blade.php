<x-layouts.app title="Panel · Control Escolar">

    {{-- ── Encabezado ── --}}
    <header class="mb-10">
        <p class="text-[13px] text-mid mb-2">Ciclo 2026B · Segundo parcial</p>
        <h1 class="font-serif text-[44px] leading-tight text-ink">Buenos días, {{ explode(' ', auth()->user()->name ?? 'Mariana')[0] }}</h1>
    </header>

    {{-- ── Indicadores ── --}}
    <section aria-label="Indicadores principales" class="grid grid-cols-4 gap-0 mb-12">
        <div class="pr-8 border-r border-mist">
            <x-stat label="Alumnos activos" value="482" note="6 altas esta semana" />
        </div>
        <div class="px-8 border-r border-mist">
            <x-stat label="Asistencia hoy" value="94 %" note="452 presentes" />
        </div>
        <div class="px-8 border-r border-mist">
            <x-stat label="Calificaciones capturadas" value="71 %" note="5 grupos pendientes" />
        </div>
        <div class="pl-8">
            <x-stat label="Trámites abiertos" value="12" note="3 sin atender" />
        </div>
    </section>

    {{-- ── Dos columnas ── --}}
    <div class="grid grid-cols-2 gap-12">

        {{-- Captura de calificaciones --}}
        <section aria-label="Captura de calificaciones por grupo">
            <h2 class="font-serif text-[26px] text-ink mb-6">Captura de calificaciones</h2>

            <div class="flex flex-col gap-5">
                <x-progress-bar label="1.° A" :percent="100" />
                <x-progress-bar label="1.° B" :percent="92" />
                <x-progress-bar label="3.° A" :percent="78" />
                <x-progress-bar label="3.° B" :percent="64" />
                <x-progress-bar label="5.° A" :percent="41" />
            </div>
        </section>

        {{-- Por revisar --}}
        <section aria-label="Elementos por revisar">
            <h2 class="font-serif text-[26px] text-ink mb-6">Por revisar</h2>

            <ul class="flex flex-col" role="list">
                <li class="flex items-center justify-between py-4 border-b border-mist">
                    <div class="flex flex-col">
                        <span class="text-[15px] font-medium text-ink">Cambio de calificación</span>
                        <span class="text-[13px] text-mid">3.° B · Programación</span>
                    </div>
                    <x-chip variant="risk">Requiere aprobación</x-chip>
                </li>

                <li class="flex items-center justify-between py-4 border-b border-mist">
                    <div class="flex flex-col">
                        <span class="text-[15px] font-medium text-ink">Constancia de estudios</span>
                        <span class="text-[13px] text-mid">Dafne Ríos</span>
                    </div>
                    <x-chip variant="approved">En proceso</x-chip>
                </li>

                <li class="flex items-center justify-between py-4 border-b border-mist">
                    <div class="flex flex-col">
                        <span class="text-[15px] font-medium text-ink">Baja temporal</span>
                        <span class="text-[13px] text-mid">Iván Cruz</span>
                    </div>
                    <x-chip variant="pending">Nueva</x-chip>
                </li>
            </ul>
        </section>

    </div>

    {{-- ── Pie ── --}}
    <footer class="mt-16 pt-6 border-t border-mist">
        <p class="text-[13px] text-mid">
            Última sesión: hoy, 08:12. Los cambios de calificaciones quedan registrados en la bitácora.
        </p>
    </footer>

</x-layouts.app>
