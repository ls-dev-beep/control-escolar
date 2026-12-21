<?php

namespace App\Livewire\Inscripciones;

use App\Models\Alumno;
use App\Models\BitacoraAuditoria;
use App\Models\Contacto;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\Component;

/**
 * Wizard de inscripción de alumno en 3 pasos:
 *  1. Datos generales
 *  2. Domicilio
 *  3. Persona de contacto (obligatoria)
 *
 * Se usa tanto para alta como para edición.
 */
class WizardInscripcion extends Component
{
    use AuthorizesRequests;

    public int $paso = 1;

    /** null = alta; con valor = edición */
    public ?int $alumnoId = null;

    // ── Paso 1: datos generales ──
    public string $nia = '';
    public string $apellidos = '';
    public string $nombre = '';
    public string $sexo = '';
    public string $fechaNacimiento = '';
    public string $nacionalidad = 'México';
    public string $curp = '';
    public string $correoInstitucional = '';
    public string $correoPersonal = '';
    public string $paisNacimiento = 'México';
    public string $estadoNacimiento = '';
    public string $municipioNacimiento = '';
    public string $tipoSangre = '';
    public string $nombrePadreTutor = '';
    public string $imss = '';
    public bool $grupoIndigena = false;
    public bool $hablaDialecto = false;
    public bool $madreSoltera = false;
    public string $password = '';
    public string $password_confirmation = '';

    // ── Paso 2: domicilio ──
    public string $calle = '';
    public string $colonia = '';
    public string $poblacion = '';
    public string $cp = '';
    public string $pais = 'México';
    public string $estado = '';
    public string $municipio = '';

    /** Colonias encontradas para el CP consultado (para elegir en un select) */
    public array $colonias = [];
    public string $cpMensaje = '';
    public bool $cpEncontrado = false;

    // ── Paso 3: persona de contacto ──
    public string $contactoNombre = '';
    public string $contactoTelefono = '';
    public string $contactoCorreo = '';
    public string $contactoParentesco = '';
    public string $contactoCalle = '';
    public string $contactoColonia = '';
    public string $contactoPoblacion = '';
    public string $contactoCp = '';
    public string $contactoPais = 'México';
    public string $contactoEstado = '';
    public string $contactoMunicipio = '';

    public function mount($alumno = null): void
    {
        if ($alumno instanceof Alumno) {
            // Autorización en servidor para edición
            $this->authorize('update', $alumno);
            $this->cargarAlumno($alumno);
        } else {
            // Autorización en servidor para alta
            $this->authorize('create', Alumno::class);
            $this->nia = Alumno::siguienteNia();
        }
    }

    protected function cargarAlumno(Alumno $alumno): void
    {
        $this->alumnoId = $alumno->id;
        $user = $alumno->user;
        $contacto = $alumno->contacto;

        // Datos generales
        $this->nia = $alumno->nia;
        if ($user?->nombre && $user?->apellidos) {
            $this->nombre = $user->nombre;
            $this->apellidos = $user->apellidos;
        } else {
            // Respaldo para registros antiguos sin nombre/apellidos separados
            $partes = preg_split('/\s+/', trim((string) $user?->name), 2);
            $this->nombre = $partes[0] ?? '';
            $this->apellidos = $partes[1] ?? '';
        }
        $this->sexo = (string) $alumno->sexo;
        $this->fechaNacimiento = $user?->fecha_nacimiento
            ? \Illuminate\Support\Str::before((string) $user->fecha_nacimiento, ' ')
            : '';
        $this->nacionalidad = $alumno->nacionalidad;
        $this->curp = $alumno->curp;
        $this->correoInstitucional = (string) $user?->email;
        $this->correoPersonal = (string) $alumno->correo_personal;
        $this->paisNacimiento = $alumno->pais_nacimiento;
        $this->estadoNacimiento = (string) $alumno->estado_nacimiento;
        $this->municipioNacimiento = (string) $alumno->municipio_nacimiento;
        $this->tipoSangre = (string) $alumno->tipo_sangre;
        $this->nombrePadreTutor = (string) $alumno->nombre_padre_tutor;
        $this->imss = (string) $alumno->imss;
        $this->grupoIndigena = (bool) $alumno->grupo_indigena;
        $this->hablaDialecto = (bool) $alumno->habla_dialecto;
        $this->madreSoltera = (bool) $alumno->madre_soltera;

        // Domicilio
        $this->calle = (string) $alumno->direccion;
        $this->colonia = (string) $alumno->colonia;
        $this->poblacion = (string) $alumno->poblacion;
        $this->cp = (string) $alumno->cp;
        $this->pais = $alumno->pais;
        $this->estado = (string) $alumno->estado;
        $this->municipio = (string) $alumno->municipio;

        // Persona de contacto
        if ($contacto) {
            $this->contactoNombre = $contacto->nombre;
            $this->contactoTelefono = $contacto->telefono;
            $this->contactoCorreo = $contacto->email;
            $this->contactoParentesco = (string) $contacto->parentesco;
            $this->contactoCalle = (string) $contacto->calle;
            $this->contactoColonia = (string) $contacto->colonia;
            $this->contactoPoblacion = (string) $contacto->poblacion;
            $this->contactoCp = (string) $contacto->cp;
            $this->contactoPais = $contacto->pais;
            $this->contactoEstado = (string) $contacto->estado;
            $this->contactoMunicipio = (string) $contacto->municipio;
        }
    }

    // ── Consulta de código postal ──

    /** Se dispara al escribir el CP (con debounce en la vista). */
    public function updatedCp(): void
    {
        $this->buscarCp();
    }

    /**
     * Consulta el CP en una API pública (SEPOMEX) y rellena los datos
     * disponibles: estado, municipio, población y colonia.
     * Si no responde o no existe, el usuario captura a mano.
     */
    public function buscarCp(): void
    {
        $this->colonias = [];
        $this->cpMensaje = '';
        $this->cpEncontrado = false;

        $cp = trim($this->cp);

        if (! preg_match('/^\d{5}$/', $cp)) {
            return;
        }

        try {
            $respuesta = Http::timeout(3)
                ->acceptJson()
                ->get("https://postali.app/api/v1/mx/cp/{$cp}");
        } catch (\Throwable $e) {
            $this->cpMensaje = 'No fue posible consultar el código postal. Captura los datos manualmente.';

            return;
        }

        if (! $respuesta->ok()) {
            $this->cpMensaje = 'No se encontró información para ese código postal. Captura los datos manualmente.';

            return;
        }

        $datos = $respuesta->json();

        $this->estado = $datos['estado'] ?? $this->estado;
        $this->municipio = $datos['municipio'] ?? $this->municipio;
        $this->pais = 'México';

        $asentamientos = $datos['asentamientos'] ?? [];
        $colonias = array_values(array_unique(array_filter(array_map(
            fn ($a) => trim((string) ($a['nombre'] ?? '')),
            $asentamientos,
        ))));

        if ($colonias !== []) {
            $this->colonias = $colonias;
            $this->colonia = $colonias[0];

            $ciudad = trim((string) ($asentamientos[0]['ciudad'] ?? ''));
            $this->poblacion = $ciudad !== '' ? $ciudad : (string) ($this->municipio ?: $this->poblacion);
        }

        $this->cpEncontrado = true;
        $this->cpMensaje = 'CP encontrado: ' . $this->municipio . ', ' . $this->estado;
    }

    // ── Navegación entre pasos ──
    public function siguiente(): void
    {
        $this->validar($this->reglasPaso($this->paso));
        $this->paso = min(3, $this->paso + 1);
    }

    public function anterior(): void
    {
        $this->paso = max(1, $this->paso - 1);
    }

    /** Permite regresar a un paso ya completado desde los indicadores. */
    public function irAPaso(int $paso): void
    {
        if ($paso >= 1 && $paso <= $this->paso) {
            $this->paso = $paso;
        }
    }

    /** Submit del formulario: avanza o guarda según el paso. */
    public function avanzar(): void
    {
        if ($this->paso < 3) {
            $this->siguiente();
        } else {
            $this->guardar();
        }
    }

    // ── Validación por paso ──

    protected function validar(array $reglas): void
    {
        $this->normalizar();

        // Las cadenas vacías se tratan como null para que 'nullable' funcione
        $datos = [];
        foreach (array_keys($reglas) as $campo) {
            $valor = $this->{$campo};
            $datos[$campo] = is_string($valor) && trim($valor) === '' ? null : $valor;
        }

        // La regla 'confirmed' requiere el campo hermano en los datos validados
        if (array_key_exists('password', $reglas)) {
            $datos['password_confirmation'] = $this->password_confirmation !== ''
                ? $this->password_confirmation
                : null;
        }

        Validator::make($datos, $reglas, $this->mensajes(), $this->atributos())->validate();
    }

    protected function normalizar(): void
    {
        $this->curp = strtoupper(trim($this->curp));
        $this->correoInstitucional = strtolower(trim($this->correoInstitucional));
        $this->correoPersonal = strtolower(trim($this->correoPersonal));
        $this->contactoCorreo = strtolower(trim($this->contactoCorreo));

        $campos = [
            'nia', 'apellidos', 'nombre', 'nacionalidad', 'estadoNacimiento',
            'municipioNacimiento', 'nombrePadreTutor', 'imss',
            'calle', 'colonia', 'poblacion', 'cp', 'pais', 'estado', 'municipio',
            'contactoNombre', 'contactoTelefono', 'contactoParentesco',
            'contactoCalle', 'contactoColonia', 'contactoPoblacion',
            'contactoCp', 'contactoPais', 'contactoEstado', 'contactoMunicipio',
        ];

        foreach ($campos as $campo) {
            $this->{$campo} = trim($this->{$campo});
        }
    }

    protected function reglasPaso(int $paso): array
    {
        return match ($paso) {
            1 => $this->reglasPaso1(),
            2 => $this->reglasPaso2(),
            default => $this->reglasPaso3(),
        };
    }

    protected function reglasPaso1(): array
    {
        $userId = $this->alumnoId
            ? Alumno::query()->whereKey($this->alumnoId)->value('user_id')
            : null;

        $password = [
            'string', 'min:10', 'confirmed',
            'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/', 'regex:/[^A-Za-z0-9]/',
        ];
        array_unshift($password, $this->alumnoId ? 'nullable' : 'required');

        return [
            'nia' => ['required', 'string', 'max:20', 'regex:/^\d+$/', Rule::unique('alumnos', 'nia')->ignore($this->alumnoId)],
            'apellidos' => ['required', 'string', 'max:60'],
            'nombre' => ['required', 'string', 'max:60'],
            'sexo' => ['required', Rule::in(['M', 'F', 'Otro'])],
            'fechaNacimiento' => ['required', 'date', 'before:today', 'after:1990-01-01'],
            'nacionalidad' => ['required', 'string', 'max:60'],
            'curp' => ['required', 'string', 'size:18', 'regex:/^[A-Z]{4}\d{6}[HM][A-Z]{5}[A-Z\d]\d$/', Rule::unique('alumnos', 'curp')->ignore($this->alumnoId)],
            'correoInstitucional' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'correoPersonal' => ['required', 'string', 'email', 'max:255'],
            'paisNacimiento' => ['required', 'string', 'max:100'],
            'estadoNacimiento' => ['required', 'string', 'max:100'],
            'municipioNacimiento' => ['required', 'string', 'max:100'],
            'tipoSangre' => ['nullable', Rule::in(['O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-'])],
            'nombrePadreTutor' => ['nullable', 'string', 'max:120'],
            'imss' => ['nullable', 'string', 'regex:/^\d{11}$/'],
            'grupoIndigena' => ['boolean'],
            'hablaDialecto' => ['boolean'],
            'madreSoltera' => ['boolean'],
            'password' => $password,
        ];
    }

    protected function reglasPaso2(): array
    {
        return [
            'calle' => ['required', 'string', 'max:255'],
            'colonia' => ['required', 'string', 'max:100'],
            'poblacion' => ['required', 'string', 'max:100'],
            'cp' => ['required', 'string', 'size:5', 'regex:/^\d{5}$/'],
            'pais' => ['required', 'string', 'max:100'],
            'estado' => ['required', 'string', 'max:100'],
            'municipio' => ['required', 'string', 'max:100'],
        ];
    }

    protected function reglasPaso3(): array
    {
        return [
            'contactoNombre' => ['required', 'string', 'max:120'],
            'contactoTelefono' => ['required', 'string', 'regex:/^\d{10}$/'],
            'contactoCorreo' => ['required', 'string', 'email', 'max:255'],
            'contactoParentesco' => ['nullable', Rule::in(['Madre', 'Padre', 'Abuelo/a', 'Tío/a', 'Hermano/a', 'Otro'])],
            'contactoCalle' => ['nullable', 'string', 'max:255'],
            'contactoColonia' => ['nullable', 'string', 'max:100'],
            'contactoPoblacion' => ['nullable', 'string', 'max:100'],
            'contactoCp' => ['nullable', 'string', 'regex:/^(\d{5})?$/'],
            'contactoPais' => ['required', 'string', 'max:100'],
            'contactoEstado' => ['nullable', 'string', 'max:100'],
            'contactoMunicipio' => ['nullable', 'string', 'max:100'],
        ];
    }

    protected function atributos(): array
    {
        return [
            'nia' => 'cuenta (NIA)',
            'apellidos' => 'apellidos',
            'nombre' => 'nombre',
            'sexo' => 'género',
            'fechaNacimiento' => 'fecha de nacimiento',
            'nacionalidad' => 'país',
            'curp' => 'CURP',
            'correoInstitucional' => 'correo institucional',
            'correoPersonal' => 'correo personal',
            'paisNacimiento' => 'país de nacimiento',
            'estadoNacimiento' => 'estado de nacimiento',
            'municipioNacimiento' => 'municipio de nacimiento',
            'tipoSangre' => 'tipo de sangre',
            'nombrePadreTutor' => 'nombre del padre o tutor',
            'imss' => 'número de IMSS',
            'password' => 'contraseña',
            'calle' => 'calle',
            'colonia' => 'colonia',
            'poblacion' => 'población',
            'cp' => 'código postal',
            'pais' => 'país',
            'estado' => 'estado',
            'municipio' => 'municipio',
            'contactoNombre' => 'nombre de la persona de contacto',
            'contactoTelefono' => 'teléfono de la persona de contacto',
            'contactoCorreo' => 'correo de la persona de contacto',
            'contactoParentesco' => 'parentesco',
            'contactoCalle' => 'calle del contacto',
            'contactoColonia' => 'colonia del contacto',
            'contactoPoblacion' => 'población del contacto',
            'contactoCp' => 'código postal del contacto',
            'contactoPais' => 'país del contacto',
            'contactoEstado' => 'estado del contacto',
            'contactoMunicipio' => 'municipio del contacto',
        ];
    }

    protected function mensajes(): array
    {
        return [
            'curp.regex' => 'El CURP no tiene un formato válido (debe ser de 18 caracteres).',
            'nia.regex' => 'La cuenta (NIA) solo debe contener números.',
            'fechaNacimiento.before' => 'Revisa la fecha de nacimiento.',
            'fechaNacimiento.after' => 'La fecha de nacimiento no es válida.',
            'imss.regex' => 'El número de IMSS debe tener 11 dígitos.',
            'cp.regex' => 'El código postal debe tener 5 dígitos.',
            'contactoTelefono.regex' => 'El teléfono debe tener 10 dígitos.',
            'password.regex' => 'La contraseña debe contener al menos una mayúscula, una minúscula, un número y un símbolo.',
            'password.min' => 'La contraseña debe tener al menos 10 caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
        ];
    }

    // ── Guardado ──

    public function guardar(): void
    {
        // Autorización SIEMPRE en servidor, aunque la UI oculte la acción.
        // Se carga el modelo primero para evitar IDOR por alumnoId manipulado.
        $alumnoAEditar = $this->alumnoId ? Alumno::findOrFail($this->alumnoId) : null;
        $this->authorize($alumnoAEditar ? 'update' : 'create', $alumnoAEditar ?? Alumno::class);

        // Revalida los 3 pasos completos antes de persistir
        $this->validar(array_merge(
            $this->reglasPaso1(),
            $this->reglasPaso2(),
            $this->reglasPaso3(),
        ));

        $esAlta = $this->alumnoId === null;

        DB::transaction(function () use ($esAlta) {
            $nombreCompleto = trim($this->nombre . ' ' . $this->apellidos);

            $datosAlumno = [
                'curp' => $this->curp,
                'nia' => $this->nia,
                'nacionalidad' => $this->nacionalidad,
                'pais_nacimiento' => $this->paisNacimiento,
                'estado_nacimiento' => $this->estadoNacimiento,
                'municipio_nacimiento' => $this->municipioNacimiento,
                'correo_personal' => $this->correoPersonal,
                'nombre_padre_tutor' => $this->nombrePadreTutor ?: null,
                'imss' => $this->imss ?: null,
                'grupo_indigena' => $this->grupoIndigena,
                'habla_dialecto' => $this->hablaDialecto,
                'madre_soltera' => $this->madreSoltera,
                'sexo' => $this->sexo,
                'tipo_sangre' => $this->tipoSangre ?: null,
                'direccion' => $this->calle,
                'pais' => $this->pais,
                'colonia' => $this->colonia,
                'poblacion' => $this->poblacion,
                'municipio' => $this->municipio,
                'estado' => $this->estado,
                'cp' => $this->cp,
            ];

            $datosContacto = [
                'nombre' => $this->contactoNombre,
                'telefono' => $this->contactoTelefono,
                'email' => $this->contactoCorreo,
                'parentesco' => $this->contactoParentesco ?: null,
                'calle' => $this->contactoCalle ?: null,
                'colonia' => $this->contactoColonia ?: null,
                'poblacion' => $this->contactoPoblacion ?: null,
                'cp' => $this->contactoCp ?: null,
                'pais' => $this->contactoPais,
                'estado' => $this->contactoEstado ?: null,
                'municipio' => $this->contactoMunicipio ?: null,
            ];

            if ($esAlta) {
                $user = User::create([
                    'name' => $nombreCompleto,
                    'nombre' => $this->nombre,
                    'apellidos' => $this->apellidos,
                    'email' => $this->correoInstitucional,
                    'password' => $this->password,
                    'rol' => 'alumno',
                    'fecha_nacimiento' => $this->fechaNacimiento,
                    'activo' => true,
                ]);

                $alumno = Alumno::create($datosAlumno + ['user_id' => $user->id, 'activo' => true]);
                $alumno->contacto()->create($datosContacto);

                BitacoraAuditoria::registrar('crear', 'alumno', $alumno->id, [
                    'nia' => $alumno->nia,
                    'curp' => $alumno->curp,
                    'nombre' => $nombreCompleto,
                ]);
            } else {
                $alumno = Alumno::with('user')->findOrFail($this->alumnoId);
                $antes = $alumno->only(['curp', 'nia']);

                $datosUser = [
                    'name' => $nombreCompleto,
                    'nombre' => $this->nombre,
                    'apellidos' => $this->apellidos,
                    'email' => $this->correoInstitucional,
                    'fecha_nacimiento' => $this->fechaNacimiento,
                ];

                if ($this->password !== '') {
                    $datosUser['password'] = $this->password;
                }

                $alumno->user->update($datosUser);
                $alumno->update($datosAlumno);
                Contacto::updateOrCreate(['alumno_id' => $alumno->id], $datosContacto);

                BitacoraAuditoria::registrar('editar', 'alumno', $alumno->id, [
                    'antes' => $antes,
                    'despues' => $alumno->only(['curp', 'nia']),
                ]);
            }
        });

        session()->flash('success', $esAlta
            ? 'Inscripción registrada correctamente.'
            : 'Inscripción actualizada correctamente.');

        $this->redirectRoute('alumnos.index');
    }

    public function render()
    {
        return view('livewire.inscripciones.wizard-inscripcion');
    }
}
