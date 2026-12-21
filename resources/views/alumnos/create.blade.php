<x-layouts.app title="Nuevo alumno · Control Escolar">

    <x-page-header
        breadcrumb="Alumnos / Nuevo"
        title="Nuevo alumno"
        subtitle="Registra los datos de acceso, escolares y del tutor legal"
    >
        <x-slot:actions>
            <x-button href="{{ route('alumnos.index') }}" variant="secondary">Cancelar</x-button>
        </x-slot:actions>
    </x-page-header>

    @if($errors->any())
        <div role="alert" class="mt-8 rounded-[14px] border border-deep bg-mist/40 px-4 py-3 text-[14px] text-deep">
            Revisa los campos marcados: hay {{ $errors->count() }} {{ $errors->count() === 1 ? 'error' : 'errores' }} por corregir.
        </div>
    @endif

    <form method="POST" action="{{ route('alumnos.store') }}" class="mt-10">
        @csrf

        @include('alumnos._form', ['tutores' => $tutores, 'alumno' => null, 'nextNia' => $nextNia])

        <div class="mt-12 pt-6 border-t border-mist flex items-center gap-4">
            <x-button type="submit" variant="primary">Registrar alumno</x-button>
            <x-button href="{{ route('alumnos.index') }}" variant="ghost">Volver</x-button>
        </div>
    </form>

</x-layouts.app>
