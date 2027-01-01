@php
    $docente = $docente ?? null;
    $user = $docente?->user;
    $isEdit = $docente !== null;
    $passwordPlaceholder = $isEdit ? 'Dejar vacío para no cambiar' : '••••••••';
    $passwordRequired = !$isEdit;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <x-input
        label="Nombre completo" name="name"
        :value="old('name', $user?->name)"
        placeholder="Ej. María García López"
        required
        :error="$errors->first('name')"
        class="md:col-span-2"
    />

    <x-input
        label="Correo institucional" name="email" type="email"
        :value="old('email', $user?->email)"
        placeholder="Ej. maria.garcia@control-escolar.test"
        required
        :error="$errors->first('email')"
    />

    <x-input
        label="Contraseña" name="password" type="password"
        :placeholder="$passwordPlaceholder"
        :required="$passwordRequired"
        :error="$errors->first('password')"
    />

    <x-input
        label="Confirmar contraseña" name="password_confirmation" type="password"
        :placeholder="$passwordPlaceholder"
        :required="$passwordRequired"
        :error="$errors->first('password_confirmation')"
    />

    <x-input
        label="RFC" name="rfc"
        :value="old('rfc', $docente?->rfc)"
        placeholder="Ej. GARL850312ABC" required maxlength="13"
        :error="$errors->first('rfc')"
    />

    <x-input
        label="Cédula profesional" name="cedula_profesional"
        :value="old('cedula_profesional', $docente?->cedula_profesional)"
        placeholder="Ej. 7890123" required
        :error="$errors->first('cedula_profesional')"
    />

    <x-input
        label="Especialidad" name="especialidad"
        :value="old('especialidad', $docente?->especialidad)"
        placeholder="Ej. Matemáticas" required
        :error="$errors->first('especialidad')"
        class="md:col-span-2"
    />

    <x-input
        label="Fecha de ingreso" name="fecha_ingreso" type="date"
        :value="old('fecha_ingreso', $docente?->fecha_ingreso?->format('Y-m-d'))"
        required :error="$errors->first('fecha_ingreso')"
    />

    <div class="flex items-end pb-3 md:col-span-2">
        <label class="flex items-center gap-3 text-[15px] text-ink cursor-pointer">
            <input
                type="checkbox" name="activo" value="1"
                {{ old('activo', $docente?->activo ?? true) ? 'checked' : '' }}
                class="h-5 w-5 rounded border-mid accent-deep"
            />
            Docente activo
        </label>
    </div>

</div>
