<nav class="fixed top-0 left-0 w-full z-50 flex items-center justify-between py-6 px-8 bg-gradient-to-b from-black/70 to-transparent">
    {{-- 
       1. fixed top-0 left-0 w-full: Fuerza a la barra a ocupar todo el ancho de la pantalla, ignorando restricciones del contenedor padre.
       2. justify-between: Manda el título al extremo izquierdo y los botones al derecho.
       3. bg-gradient...: Mejora la lectura del texto blanco sobre imágenes.
    --}}

    {{-- LADO IZQUIERDO: TÍTULO / LOGO --}}
    <div class="flex items-center">
        <a href="/" wire:navigate class="flex items-center gap-3 group transition-transform duration-300 hover:scale-[1.02]">
            {{-- Puedes descomentar tu logo si lo deseas --}}
            {{-- <img src="{{ asset('img/UNAM.png') }}" class="h-10 w-auto drop-shadow-md" alt="Logo"> --}}
            
            <span class="text-2xl font-extrabold text-white tracking-wide drop-shadow-lg group-hover:text-blue-100 transition">
                Sistema Web Gimnasio - UNAM
            </span>
        </a>
    </div>

    {{-- LADO DERECHO: BOTONES DE ACCIÓN --}}
    <div class="flex items-center gap-4"> {{-- gap-4 separa los botones entre sí --}}
        
        {{-- Link Activar Cuenta --}}
        <a
            href="{{ route('activar.cuenta') }}"
            class="hidden md:inline-block rounded-full bg-white/20 px-5 py-2.5 text-sm font-semibold text-white backdrop-blur-md border border-white/30 transition hover:bg-white/30 focus:outline-none focus:ring-2 focus:ring-white/50 shadow-lg"
            wire:navigate
        >
            Activa tu cuenta
        </a>

        @auth
            {{-- Link Mi Portal --}}
            <a
                href="{{ Auth::user()->esEstudiante() ? route('portal.dashboard') : route('dashboard') }}"
                class="rounded-full bg-blue-600 px-6 py-2.5 text-sm font-bold text-white shadow-xl transition transform hover:bg-blue-500 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-white/50 ring-offset-2 ring-offset-transparent"
                wire:navigate
            >
                <i class="fas fa-columns mr-2"></i> Mi Portal
            </a>
        @else
            {{-- Link Iniciar Sesión --}}
            <a
                href="{{ route('login') }}"
                class="rounded-full bg-gradient-to-r from-blue-700 to-blue-600 px-6 py-2.5 text-sm font-bold text-white shadow-xl transition transform hover:from-blue-600 hover:to-blue-500 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-transparent"
                wire:navigate
            >
                <i class="fas fa-sign-in-alt mr-2"></i> Iniciar Sesión
            </a>
        @endauth
    </div>
</nav>