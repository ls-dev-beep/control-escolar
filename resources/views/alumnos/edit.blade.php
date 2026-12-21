<x-layouts.app title="Editar inscripción · Control Escolar">

    <x-page-header
        breadcrumb="Alumnos / Editar"
        title="Editar inscripción"
        subtitle="{{ $alumno->user->name }} · Cuenta {{ $alumno->nia }}"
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

    <livewire:inscripciones.wizard-inscripcion :alumno="$alumno" />

</x-layouts.app>
