<x-layouts.app title="Inscripción de alumno · Control Escolar">

    <x-page-header
        breadcrumb="Alumnos / Inscripción"
        title="Inscripción de alumno"
        subtitle="Registra a un nuevo alumno en 3 pasos: datos generales, domicilio y persona de contacto"
    >
        <x-slot:actions>
            <x-button href="{{ route('alumnos.index') }}" variant="secondary">Ver listado</x-button>
        </x-slot:actions>
    </x-page-header>

    @if(session('success'))
        <div role="status" class="mt-8 rounded-[14px] border border-mid bg-mist/40 px-4 py-3 text-[14px] text-deep">
            {{ session('success') }}
        </div>
    @endif

    <livewire:inscripciones.wizard-inscripcion />

</x-layouts.app>
