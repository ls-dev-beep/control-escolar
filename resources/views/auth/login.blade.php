<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar sesión · Control Escolar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper text-ink antialiased">

    <div class="flex min-h-screen">

        {{-- ── Panel izquierdo (46%) ── --}}
        <section class="relative w-[46%] bg-ink text-paper overflow-hidden flex flex-col justify-between p-12"
                 aria-hidden="true">
            {{-- Degradados radiales suaves --}}
            <div class="absolute inset-0 pointer-events-none" style="
                background:
                    radial-gradient(ellipse 80% 60% at 15% 10%, rgba(79,108,98,0.45) 0%, transparent 60%),
                    radial-gradient(ellipse 70% 70% at 85% 90%, rgba(41,66,57,0.7) 0%, transparent 55%);
            "></div>

            <div class="relative z-10">
                <span class="font-serif text-[22px]">Control Escolar</span>
            </div>

            <div class="relative z-10 flex flex-col gap-6">
                <h1 class="font-serif text-[64px] leading-[1.1]">
                    Cada ciclo,<br>en orden.
                </h1>
                <p class="text-[15px] text-paper/70 max-w-[340px] leading-relaxed">
                    Calificaciones, asistencia y trámites de tu plantel en un solo lugar.
                </p>
            </div>

            <div class="relative z-10">
                <span class="text-[13px] text-paper/50">Ciclo escolar 2026B</span>
            </div>
        </section>

        {{-- ── Panel derecho (54%) ── --}}
        <section class="w-[54%] bg-paper flex items-center justify-center px-12" aria-label="Formulario de acceso">
            <div class="w-full max-w-[380px]">

                <h2 class="font-serif text-[36px] text-ink mb-1">Inicia sesión</h2>
                <p class="text-[15px] text-mid mb-8">Usa tu correo institucional.</p>

                @if($errors->any())
                    <div role="alert" class="mb-6 rounded-[14px] border border-deep bg-mist/40 px-4 py-3 text-[14px] text-deep">
                        No pudimos iniciar sesión con esos datos. Verifica tu correo y contraseña.
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
                    @csrf

                    <x-input
                        label="Correo"
                        name="email"
                        type="email"
                        placeholder="nombre@plantel.edu.mx"
                        :required="true"
                        autocomplete="email"
                        :error="$errors->first('email')"
                    />

                    <x-input
                        label="Contraseña"
                        name="password"
                        type="password"
                        placeholder="••••••••••••"
                        :required="true"
                        autocomplete="current-password"
                        :error="$errors->first('password')"
                    />

                    <x-button type="submit" variant="primary" class="w-full">
                        Entrar
                    </x-button>

                    <a href="{{ route('password.request') }}" class="text-[14px] text-mid underline underline-offset-2 hover:text-ink self-start">
                        ¿Olvidaste tu contraseña?
                    </a>
                </form>

                <hr class="border-mist my-6">

                <p class="text-[13px] text-mid leading-relaxed">
                    Los administradores confirman su identidad con un código de verificación en cada inicio de sesión.
                </p>

            </div>
        </section>

    </div>

</body>
</html>
