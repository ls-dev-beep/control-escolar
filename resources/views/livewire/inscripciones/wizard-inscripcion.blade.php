<div class="mt-8">

    {{-- ── Indicadores de paso ── --}}
    <nav aria-label="Pasos de la inscripción">
        <ol class="flex flex-wrap gap-3">
            @foreach (['Datos generales', 'Domicilio', 'Persona de contacto'] as $i => $titulo)
                @php $numero = $i + 1; @endphp
                <li>
                    <button
                        type="button"
                        wire:click="irAPaso({{ $numero }})"
                        @if($numero > $paso) disabled @endif
                        @if($paso === $numero) aria-current="step" @endif
                        class="inline-flex items-center gap-2 rounded-full border px-4 h-9 text-[13px] font-medium transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-deep
                            {{ $paso === $numero
                                ? 'bg-deep text-paper border-deep'
                                : ($numero < $paso ? 'border-mid text-deep hover:bg-mist/40' : 'border-mist text-mid cursor-not-allowed') }}"
                    >
                        <span class="flex items-center justify-center w-5 h-5 rounded-full text-[12px] {{ $paso === $numero ? 'bg-paper/25' : 'bg-mist/60' }}" aria-hidden="true">
                            {{ $numero }}
                        </span>
                        {{ $titulo }}
                    </button>
                </li>
            @endforeach
        </ol>
    </nav>

    <form wire:submit.prevent="avanzar" class="mt-8 rounded-[14px] border border-mist bg-white/50 p-6 sm:p-8">

        @if($errors->any())
            <div role="alert" class="mb-8 rounded-[14px] border border-mid bg-mist/40 px-4 py-3 text-[14px] text-deep">
                Hay campos por corregir antes de continuar. Revísalos marcados abajo.
            </div>
        @endif

        {{-- ═══════════ Paso 1: datos generales ═══════════ --}}
        @if($paso === 1)
            <fieldset>
                <legend class="font-serif text-[26px] text-ink mb-6">Datos generales</legend>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-input
                        label="Cuenta (NIA)" name="nia" wire:model="nia" :value="$nia"
                        :readonly="! $alumnoId" required
                        :error="$errors->first('nia')"
                    >
                        <x-slot:hint>
                            {{ $alumnoId
                                ? 'Puedes editar la cuenta del alumno.'
                                : 'Se genera automáticamente con el siguiente disponible.' }}
                        </x-slot:hint>
                    </x-input>

                    <x-select
                        label="Género" name="sexo" wire:model="sexo" :selected="$sexo"
                        :options="['M' => 'Hombre', 'F' => 'Mujer', 'Otro' => 'Otro']"
                        required :error="$errors->first('sexo')"
                    />

                    <x-input
                        label="Apellidos" name="apellidos" wire:model="apellidos" :value="$apellidos"
                        placeholder="Ej. López Gutiérrez" required autocomplete="family-name"
                        :error="$errors->first('apellidos')"
                    />

                    <x-input
                        label="Nombre" name="nombre" wire:model="nombre" :value="$nombre"
                        placeholder="Ej. Ana Karen" required autocomplete="given-name"
                        :error="$errors->first('nombre')"
                    />

                    <x-input
                        label="Fecha de nacimiento" name="fechaNacimiento" type="date"
                        wire:model="fechaNacimiento" :value="$fechaNacimiento"
                        required :error="$errors->first('fechaNacimiento')"
                    />

                    <x-input
                        label="País" name="nacionalidad" wire:model="nacionalidad" :value="$nacionalidad"
                        required :error="$errors->first('nacionalidad')"
                    />

                    <x-input
                        label="CURP" name="curp" wire:model="curp" :value="$curp"
                        placeholder="18 caracteres" maxlength="18" required
                        :error="$errors->first('curp')"
                    />

                    <x-select
                        label="Tipo de sangre" name="tipoSangre" wire:model="tipoSangre" :selected="$tipoSangre"
                        :options="['O+' => 'O+', 'O-' => 'O-', 'A+' => 'A+', 'A-' => 'A-', 'B+' => 'B+', 'B-' => 'B-', 'AB+' => 'AB+', 'AB-' => 'AB-']"
                        placeholder="Opcional" :error="$errors->first('tipoSangre')"
                    />

                    <x-input
                        label="Correo institucional" name="correoInstitucional" type="email"
                        wire:model="correoInstitucional" :value="$correoInstitucional"
                        placeholder="alumno@ejemplo.com" required autocomplete="email"
                        :error="$errors->first('correoInstitucional')"
                    />

                    <x-input
                        label="Correo personal" name="correoPersonal" type="email"
                        wire:model="correoPersonal" :value="$correoPersonal"
                        placeholder="alumno@correo.com" required autocomplete="email"
                        :error="$errors->first('correoPersonal')"
                    />

                    <x-input
                        label="País de nacimiento" name="paisNacimiento" wire:model="paisNacimiento" :value="$paisNacimiento"
                        required :error="$errors->first('paisNacimiento')"
                    />

                    <x-input
                        label="Estado de nacimiento" name="estadoNacimiento" wire:model="estadoNacimiento" :value="$estadoNacimiento"
                        required :error="$errors->first('estadoNacimiento')"
                    />

                    <x-input
                        label="Municipio de nacimiento" name="municipioNacimiento" wire:model="municipioNacimiento" :value="$municipioNacimiento"
                        required :error="$errors->first('municipioNacimiento')"
                    />

                    <x-input
                        label="Nombre del padre o tutor" name="nombrePadreTutor" wire:model="nombrePadreTutor" :value="$nombrePadreTutor"
                        placeholder="Opcional"
                        :error="$errors->first('nombrePadreTutor')"
                    />

                    <x-input
                        label="Número de IMSS" name="imss" wire:model="imss" :value="$imss"
                        placeholder="11 dígitos (opcional)"
                        :error="$errors->first('imss')"
                    />
                </div>

                {{-- ── Casillas ── --}}
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4 rounded-[14px] border border-mist px-5 py-4">
                    <label class="flex items-center gap-3 text-[15px] text-ink cursor-pointer">
                        <input type="checkbox" wire:model="grupoIndigena" class="h-5 w-5 rounded border-mid accent-deep" />
                        Pertenece a grupo indígena
                    </label>
                    <label class="flex items-center gap-3 text-[15px] text-ink cursor-pointer">
                        <input type="checkbox" wire:model="hablaDialecto" class="h-5 w-5 rounded border-mid accent-deep" />
                        Habla dialecto
                    </label>
                    <label class="flex items-center gap-3 text-[15px] text-ink cursor-pointer">
                        <input type="checkbox" wire:model="madreSoltera" class="h-5 w-5 rounded border-mid accent-deep" />
                        Madre soltera
                    </label>
                </div>

                {{-- ── Cuenta de acceso ── --}}
                <fieldset class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6 rounded-[14px] border border-mist p-6">
                    <legend class="px-2 font-serif text-[26px] text-ink">Cuenta de acceso</legend>

                    <x-input
                        label="Contraseña" name="password" type="password"
                        wire:model="password" autocomplete="new-password"
                        :required="! $alumnoId"
                        :error="$errors->first('password')"
                    >
                        <x-slot:hint>
                            {{ $alumnoId
                                ? 'Déjala en blanco para no cambiar la contraseña. Mínimo 10 caracteres, con mayúscula, minúscula, número y símbolo.'
                                : 'Mínimo 10 caracteres, con mayúscula, minúscula, número y símbolo.' }}
                        </x-slot:hint>
                    </x-input>

                    <x-input
                        label="Confirmar contraseña" name="password_confirmation" type="password"
                        wire:model="password_confirmation" autocomplete="new-password"
                        :required="! $alumnoId"
                        :error="$errors->first('password_confirmation')"
                    />
                </fieldset>
            </fieldset>
        @endif

        {{-- ═══════════ Paso 2: domicilio ═══════════ --}}
        @if($paso === 2)
            <fieldset>
                <legend class="font-serif text-[26px] text-ink mb-6">Domicilio del alumno</legend>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-input
                        label="Calle" name="calle" wire:model="calle" :value="$calle"
                        placeholder="Calle y número" required
                        :error="$errors->first('calle')"
                        class="md:col-span-2"
                    />

                    <x-input
                        label="Código postal" name="cp" wire:model.live.debounce.500ms="cp" :value="$cp"
                        placeholder="5 dígitos" maxlength="5" required inputmode="numeric"
                        :error="$errors->first('cp')"
                    >
                        <x-slot:hint>
                            @if($cpMensaje)
                                <span role="status" class="{{ $cpEncontrado ? 'text-deep' : 'text-mid' }}">{{ $cpMensaje }}</span>
                            @else
                                Al escribir el CP se completan estado, municipio y colonia automáticamente.
                            @endif
                        </x-slot:hint>
                    </x-input>

                    @if($colonias !== [])
                        <x-select
                            label="Colonia" name="colonia" wire:model="colonia" :selected="$colonia"
                            :options="array_combine($colonias, $colonias)"
                            required :error="$errors->first('colonia')"
                        >
                            <x-slot:hint>Elige entre las colonias de ese CP.</x-slot:hint>
                        </x-select>
                    @else
                        <x-input
                            label="Colonia" name="colonia" wire:model="colonia" :value="$colonia"
                            required :error="$errors->first('colonia')"
                        />
                    @endif

                    <x-input
                        label="Población" name="poblacion" wire:model="poblacion" :value="$poblacion"
                        required :error="$errors->first('poblacion')"
                    />

                    <x-input
                        label="País" name="pais" wire:model="pais" :value="$pais"
                        required :error="$errors->first('pais')"
                    />

                    <x-input
                        label="Estado" name="estado" wire:model="estado" :value="$estado"
                        required :error="$errors->first('estado')"
                    />

                    <x-input
                        label="Municipio" name="municipio" wire:model="municipio" :value="$municipio"
                        required :error="$errors->first('municipio')"
                    />
                </div>
            </fieldset>
        @endif

        {{-- ═══════════ Paso 3: persona de contacto ═══════════ --}}
        @if($paso === 3)
            <fieldset>
                <legend class="font-serif text-[26px] text-ink mb-2">Persona de contacto</legend>
                <p class="mb-6 text-[15px] text-mid">
                    Es obligatoria: nombre, teléfono y correo. Esta persona será notificada en caso de urgencia.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-input
                        label="Nombre completo" name="contactoNombre" wire:model="contactoNombre" :value="$contactoNombre"
                        placeholder="Ej. María Gutiérrez López" required
                        :error="$errors->first('contactoNombre')"
                        class="md:col-span-2"
                    />

                    <x-input
                        label="Teléfono" name="contactoTelefono" type="tel" wire:model="contactoTelefono" :value="$contactoTelefono"
                        placeholder="10 dígitos" maxlength="10" required autocomplete="tel"
                        :error="$errors->first('contactoTelefono')"
                    />

                    <x-input
                        label="Correo" name="contactoCorreo" type="email" wire:model="contactoCorreo" :value="$contactoCorreo"
                        placeholder="contacto@correo.com" required autocomplete="email"
                        :error="$errors->first('contactoCorreo')"
                    />

                    <x-select
                        label="Parentesco" name="contactoParentesco" wire:model="contactoParentesco" :selected="$contactoParentesco"
                        :options="['Madre' => 'Madre', 'Padre' => 'Padre', 'Abuelo/a' => 'Abuelo/a', 'Tío/a' => 'Tío/a', 'Hermano/a' => 'Hermano/a', 'Otro' => 'Otro']"
                        placeholder="Opcional" :error="$errors->first('contactoParentesco')"
                    />
                </div>

                <fieldset class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6 rounded-[14px] border border-mist p-6">
                    <legend class="px-2 font-serif text-[26px] text-ink">Domicilio del contacto</legend>
                    <p class="md:col-span-2 -mt-2 text-[12.5px] text-mid">Opcional.</p>

                    <x-input
                        label="Calle" name="contactoCalle" wire:model="contactoCalle" :value="$contactoCalle"
                        placeholder="Calle y número" :error="$errors->first('contactoCalle')"
                        class="md:col-span-2"
                    />

                    <x-input
                        label="Colonia" name="contactoColonia" wire:model="contactoColonia" :value="$contactoColonia"
                        :error="$errors->first('contactoColonia')"
                    />

                    <x-input
                        label="Población" name="contactoPoblacion" wire:model="contactoPoblacion" :value="$contactoPoblacion"
                        :error="$errors->first('contactoPoblacion')"
                    />

                    <x-input
                        label="Código postal" name="contactoCp" wire:model="contactoCp" :value="$contactoCp"
                        placeholder="5 dígitos" maxlength="5" :error="$errors->first('contactoCp')"
                    />

                    <x-input
                        label="País" name="contactoPais" wire:model="contactoPais" :value="$contactoPais"
                        required :error="$errors->first('contactoPais')"
                    />

                    <x-input
                        label="Estado" name="contactoEstado" wire:model="contactoEstado" :value="$contactoEstado"
                        :error="$errors->first('contactoEstado')"
                    />

                    <x-input
                        label="Municipio" name="contactoMunicipio" wire:model="contactoMunicipio" :value="$contactoMunicipio"
                        :error="$errors->first('contactoMunicipio')"
                    />
                </fieldset>
            </fieldset>
        @endif

        {{-- ── Navegación ── --}}
        <div class="mt-10 flex flex-wrap items-center justify-between gap-4">
            <div>
                @if($paso > 1)
                    <x-button type="button" variant="secondary" wire:click="anterior">Anterior</x-button>
                @else
                    <x-button href="{{ route('alumnos.index') }}" variant="ghost">Cancelar</x-button>
                @endif
            </div>

            <x-button
                type="submit" variant="primary"
                wire:loading.attr="disabled"
                wire:loading.class="opacity-60"
            >
                <span wire:loading.remove wire:target="avanzar">
                    {{ $paso < 3 ? 'Siguiente' : ($alumnoId ? 'Guardar cambios' : 'Registrar inscripción') }}
                </span>
                <span wire:loading wire:target="avanzar">Guardando…</span>
            </x-button>
        </div>
    </form>
</div>
