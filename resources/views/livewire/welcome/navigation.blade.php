<nav class="-mx-3 flex flex-1 justify-end items-center space-x-4"> {{-- Añadido items-center y space-x-4 --}}

    {{-- Link Activar Cuenta --}}
    <a
        href="{{ route('activar.cuenta') }}"
        class="rounded-md bg-blue-700 px-3 py-2 text-sm font-medium text-white transition hover:text-white focus:outline-none focus:ring-2 focus:ring-white/50"
        wire:navigate
    >
        Activa tu cuenta
    </a>

    @auth
        {{-- Link Mi Portal --}}
        <a
            href="{{ Auth::user()->esEstudiante() ? route('portal.dashboard') : route('dashboard') }}"
            class="rounded-md px-3 py-2 text-sm font-medium text-white transition hover:text-white focus:outline-none focus:ring-2 focus:ring-white/50"
            wire:navigate
        >
            Mi Portal
        </a>
    @else
        {{-- Link Iniciar Sesión --}}
        <a
            href="{{ route('login') }}"
             {{-- MEJORA: Botón más prominente --}}
            class="rounded-md bg-blue-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 focus:ring-offset-slate-900"
            wire:navigate
        >
            Iniciar Sesión
        </a>
    @endauth
</nav>