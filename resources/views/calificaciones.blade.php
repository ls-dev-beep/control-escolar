<x-layouts.app title="Calificaciones · Control Escolar">

    {{-- ── Encabezado ── --}}
    <x-page-header
        breadcrumb="Grupos / 3.° B"
        title="Programación · 3.° B"
        subtitle="Prof. Elena Vargas · Segundo parcial abierto hasta el 8 de enero"
    >
        <x-slot:actions>
            <x-button variant="secondary">Exportar</x-button>
            <x-button variant="primary">Guardar captura</x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- ── Tabla de calificaciones ── --}}
    <section class="mt-10" aria-label="Tabla de calificaciones del grupo">
        <x-data-table
            :headers="['Alumno', 'Parcial 1', 'Parcial 2', 'Parcial 3', 'Promedio', 'Estado']"
            caption="Calificaciones de Programación 3.° B, segundo parcial"
        >
            <tr class="border-b border-mist">
                <td class="py-5 pr-4 text-[15px] text-ink">Ana Karen López</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">9.0</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">8.5</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">9.5</td>
                <td class="py-5 pr-4 font-serif text-[20px] text-ink tabular-nums">9.0</td>
                <td class="py-5"><x-chip variant="approved">Aprobado</x-chip></td>
            </tr>

            <tr class="border-b border-mist">
                <td class="py-5 pr-4 text-[15px] text-ink">Brandon Mejía</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">7.5</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">8.0</td>
                <td class="py-5 pr-4 text-[15px] text-mid">—</td>
                <td class="py-5 pr-4 font-serif text-[20px] text-mid">—</td>
                <td class="py-5"><x-chip variant="pending">Falta captura</x-chip></td>
            </tr>

            <tr class="border-b border-mist">
                <td class="py-5 pr-4 text-[15px] text-ink">Camila Reyes</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">10</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">9.5</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">9.0</td>
                <td class="py-5 pr-4 font-serif text-[20px] text-ink tabular-nums">9.5</td>
                <td class="py-5"><x-chip variant="approved">Aprobado</x-chip></td>
            </tr>

            <tr class="border-b border-mist">
                <td class="py-5 pr-4 text-[15px] text-ink">Diego Hernández</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">6.0</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">5.5</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">6.5</td>
                <td class="py-5 pr-4 font-serif text-[20px] text-ink tabular-nums">6.0</td>
                <td class="py-5"><x-chip variant="risk">En riesgo</x-chip></td>
            </tr>

            <tr class="border-b border-mist">
                <td class="py-5 pr-4 text-[15px] text-ink">Estefanía Ruiz</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">8.0</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">7.5</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">8.5</td>
                <td class="py-5 pr-4 font-serif text-[20px] text-ink tabular-nums">8.0</td>
                <td class="py-5"><x-chip variant="approved">Aprobado</x-chip></td>
            </tr>

            <tr class="border-b border-mist">
                <td class="py-5 pr-4 text-[15px] text-ink">Fernando Salazar</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">5.0</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">6.0</td>
                <td class="py-5 pr-4 text-[15px] text-ink tabular-nums">5.5</td>
                <td class="py-5 pr-4 font-serif text-[20px] text-ink tabular-nums">5.5</td>
                <td class="py-5"><x-chip variant="risk">En riesgo</x-chip></td>
            </tr>
        </x-data-table>
    </section>

    {{-- ── Pie ── --}}
    <footer class="mt-16 pt-6 border-t border-mist">
        <p class="text-[13px] text-mid">
            Después del cierre del parcial, cualquier cambio requiere aprobación y queda registrado en la bitácora.
        </p>
    </footer>

</x-layouts.app>
