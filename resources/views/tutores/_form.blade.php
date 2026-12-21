@php
    $tutor = $tutor ?? null;
    $esEdicion = $tutor !== null;
@endphp

<div class="flex flex-col gap-10">

    {{-- ── Datos de acceso ── --}}
    <fieldset class="flex flex-col gap-5">
        <legend class="font-serif text-[26px] text-ink mb-4">Datos de acceso</legend>

        <div class="grid grid-cols-2 gap-5">
            <x-input
                label="Correo"
                name="email"
                type="email"
                placeholder="tutor@ejemplo.com"
                :value="$tutor?->email"
                :required="true"
                autocomplete="email"
                :error="$errors->first('email')"
            />
            <div></div>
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

    {{-- ── Datos del tutor ── --}}
    <fieldset class="flex flex-col gap-5">
        <legend class="font-serif text-[26px] text-ink mb-4">Datos del tutor</legend>

        <div class="grid grid-cols-3 gap-5">
            <x-input
                label="Nombre"
                name="nombre"
                :value="$tutor?->nombre"
                :required="true"
                autocomplete="given-name"
                :error="$errors->first('nombre')"
            />
            <x-input
                label="Apellido paterno"
                name="apellido_paterno"
                :value="$tutor?->apellido_paterno"
                :required="true"
                autocomplete="family-name"
                :error="$errors->first('apellido_paterno')"
            />
            <x-input
                label="Apellido materno"
                name="apellido_materno"
                :value="$tutor?->apellido_materno"
                autocomplete="family-name"
                :error="$errors->first('apellido_materno')"
            />
        </div>

        <div class="grid grid-cols-3 gap-5">
            <x-select
                label="Parentesco"
                name="parentesco"
                :options="['Madre' => 'Madre', 'Padre' => 'Padre', 'Abuelo/a' => 'Abuelo/a', 'Tío/a' => 'Tío/a', 'Hermano/a' => 'Hermano/a', 'Tutor legal' => 'Tutor legal', 'Otro' => 'Otro']"
                :selected="$tutor?->parentesco"
                :required="true"
                :error="$errors->first('parentesco')"
            />
            <x-input
                label="Teléfono"
                name="telefono"
                type="tel"
                placeholder="10 dígitos"
                :value="$tutor?->telefono"
                :required="true"
                :error="$errors->first('telefono')"
            />
            <x-input
                label="Ocupación"
                name="ocupacion"
                placeholder="Opcional"
                :value="$tutor?->ocupacion"
                :error="$errors->first('ocupacion')"
            />
        </div>

        <div class="grid grid-cols-2 gap-5">
            <x-input
                label="Dirección"
                name="direccion"
                placeholder="Calle y número"
                :value="$tutor?->direccion"
                :error="$errors->first('direccion')"
            />
            <x-input
                label="RFC (opcional)"
                name="rfc"
                placeholder="13 caracteres"
                maxlength="13"
                :value="$tutor?->rfc"
                :error="$errors->first('rfc')"
            />
        </div>
    </fieldset>

</div>
