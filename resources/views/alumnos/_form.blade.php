@php
    $alumno = $alumno ?? null;
    $esEdicion = $alumno !== null;
@endphp

<div class="flex flex-col gap-10">

    {{-- ── Datos de acceso ── --}}
    <fieldset class="flex flex-col gap-5">
        <legend class="font-serif text-[26px] text-ink mb-4">Datos de acceso</legend>

        <div class="grid grid-cols-2 gap-5">
            <x-input
                label="Nombre completo"
                name="name"
                :value="$alumno?->user?->name"
                :required="true"
                autocomplete="name"
                :error="$errors->first('name')"
            />
            <x-input
                label="Correo institucional"
                name="email"
                type="email"
                placeholder="nombre@plantel.edu.mx"
                :value="$alumno?->user?->email"
                :required="true"
                autocomplete="email"
                :error="$errors->first('email')"
            />
        </div>

        <div class="grid grid-cols-2 gap-5">
            <x-input
                label="{{ $esEdicion ? 'Nueva contraseña (opcional)' : 'Contraseña' }}"
                name="password"
                type="password"
                placeholder="Mínimo 10 caracteres"
                :required="! $esEdicion"
                autocomplete="new-password"
                :error="$errors->first('password')"
            />
            <x-input
                label="Confirmar contraseña"
                name="password_confirmation"
                type="password"
                placeholder="Repite la contraseña"
                :required="! $esEdicion"
                autocomplete="new-password"
            />
        </div>
    </fieldset>

    <hr class="border-mist">

    {{-- ── Datos del alumno ── --}}
    <fieldset class="flex flex-col gap-5">
        <legend class="font-serif text-[26px] text-ink mb-4">Datos del alumno</legend>

        <div class="grid grid-cols-3 gap-5">
            <x-input
                label="CURP"
                name="curp"
                placeholder="18 caracteres"
                :value="$alumno?->curp"
                :required="true"
                maxlength="18"
                :error="$errors->first('curp')"
            />
            <x-input
                label="NIA"
                name="nia"
                placeholder="Se asigna automáticamente"
                :value="$nextNia ?? $alumno?->nia"
                :required="true"
                :readonly="! $esEdicion"
                :error="$errors->first('nia')"
            >
                @unless($esEdicion)
                    <x-slot:hint>Siguiente disponible según el último registro</x-slot:hint>
                @endunless
            </x-input>
            <x-select
                label="Sexo"
                name="sexo"
                :options="['M' => 'Masculino', 'F' => 'Femenino', 'Otro' => 'Otro']"
                :selected="$alumno?->sexo"
                :required="true"
                :error="$errors->first('sexo')"
            />
        </div>

        <div class="grid grid-cols-3 gap-5">
            <x-input
                label="Fecha de nacimiento"
                name="fecha_nacimiento"
                type="date"
                :value="$alumno?->user?->fecha_nacimiento"
                :required="true"
                :error="$errors->first('fecha_nacimiento')"
            />
            <x-select
                label="Tipo de sangre"
                name="tipo_sangre"
                :options="['O+' => 'O+', 'O-' => 'O-', 'A+' => 'A+', 'A-' => 'A-', 'B+' => 'B+', 'B-' => 'B-', 'AB+' => 'AB+', 'AB-' => 'AB-']"
                :selected="$alumno?->tipo_sangre"
                placeholder="No especificado"
                :error="$errors->first('tipo_sangre')"
            />
            <x-input
                label="Teléfono"
                name="telefono"
                type="tel"
                placeholder="10 dígitos"
                :value="$alumno?->user?->telefono"
                :error="$errors->first('telefono')"
            />
        </div>

        <x-input
            label="Alergias"
            name="alergias"
            placeholder="Describe alergias o deja vacío"
            :value="$alumno?->alergias"
            :error="$errors->first('alergias')"
        />
    </fieldset>

    <hr class="border-mist">

    {{-- ── Domicilio ── --}}
    <fieldset class="flex flex-col gap-5">
        <legend class="font-serif text-[26px] text-ink mb-4">Domicilio</legend>

        <x-input
            label="Dirección"
            name="direccion"
            placeholder="Calle y número"
            :value="$alumno?->direccion"
            :error="$errors->first('direccion')"
        />

        <div class="grid grid-cols-3 gap-5">
            <x-input
                label="Municipio"
                name="municipio"
                :value="$alumno?->municipio"
                :error="$errors->first('municipio')"
            />
            <x-input
                label="Estado"
                name="estado"
                :value="$alumno?->estado"
                :error="$errors->first('estado')"
            />
            <x-input
                label="Código postal"
                name="cp"
                placeholder="5 dígitos"
                maxlength="5"
                :value="$alumno?->cp"
                :error="$errors->first('cp')"
            />
        </div>
    </fieldset>

    <hr class="border-mist">

    {{-- ── Tutor ── --}}
    <fieldset class="flex flex-col gap-5">
        <legend class="font-serif text-[26px] text-ink mb-4">Tutor legal</legend>

        <x-select
            label="Tutor"
            name="tutor_id"
            :options="$tutores->mapWithKeys(fn ($t) => [$t->id => $t->nombreCompleto])->all()"
            :selected="$alumno?->tutor_id"
            :required="true"
            :error="$errors->first('tutor_id')"
        />
    </fieldset>

</div>
