<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Control Escolar' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper text-ink antialiased">

    <div class="flex min-h-screen">

        {{-- ── Barra lateral ── --}}
        <aside class="fixed inset-y-0 left-0 w-[248px] bg-ink text-paper flex flex-col z-40" aria-label="Navegación principal">

            <div class="px-7 pt-8 pb-6">
                <span class="font-serif text-[22px] text-paper">Control Escolar</span>
            </div>

            <nav class="flex-1 px-4 space-y-1" aria-label="Secciones">
                @php
                    $navItems = [
                        ['label' => 'Panel',                  'route' => 'panel',           'icon' => 'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10'],
                        ['label' => 'Alumnos',                'route' => 'alumnos.index',   'icon' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-4a4 4 0 11-4-4'],
                        ['label' => 'Grupos',                 'route' => 'grupos.index',    'icon' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-4a4 4 0 11-4-4'],
                        ['label' => 'Docentes',               'route' => 'docentes.index',  'icon' => 'M16 7a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2zM16 21V5a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2zM21 12a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h13a2 2 0 012 2z'],
                        ['label' => 'Calificaciones',         'route' => 'calificaciones',  'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                        ['label' => 'Asistencia',             'route' => 'asistencia',      'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                        ['label' => 'Trámites',               'route' => 'tramites',        'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                        ['label' => 'Reportes',               'route' => 'reportes',        'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                        ['label' => 'Usuarios y permisos',    'route' => 'usuarios',        'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                    ];
                    $current = request()->route()?->getName() ?? 'panel';
                    $section = explode('.', $current)[0];
                @endphp

                @foreach($navItems as $item)
                    @php $active = $section === explode('.', $item['route'])[0]; @endphp
                    <a href="{{ route($item['route']) }}"
                       @if($active) aria-current="page" @endif
                       class="flex items-center gap-3 rounded-full px-4 py-2.5 text-[15px] transition-colors duration-150
                              {{ $active
                                  ? 'bg-deep text-paper font-medium'
                                  : 'text-paper/75 hover:text-paper hover:bg-paper/10' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                        </svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="px-6 py-6 border-t border-paper/10">
                <div class="flex items-center gap-3">
                    <span class="flex items-center justify-center w-9 h-9 rounded-full bg-deep text-paper text-[13px] font-semibold" aria-hidden="true">
                        {{ auth()->user()?->name ? strtoupper(substr(auth()->user()->name, 0, 2)) : 'MS' }}
                    </span>
                    <div class="flex flex-col leading-tight">
                        <span class="text-[14px] font-medium text-paper">{{ auth()->user()?->name ?? 'Mariana Soto' }}</span>
                        <span class="text-[12.5px] text-paper/60">{{ auth()->user()?->rol ?? 'Control escolar' }}</span>
                    </div>
                </div>
            </div>
        </aside>

        {{-- ── Área principal ── --}}
        <main class="flex-1 ml-[248px] px-10 py-10 max-w-[1200px]">
            {{ $slot }}
        </main>

    </div>

</body>
</html>
