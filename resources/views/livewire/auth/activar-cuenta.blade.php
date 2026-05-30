<div class="flex flex-col items-center min-h-screen pt-6 sm:pt-0 bg-gradient-to-br from-blue-100 via-white to-blue-50">
    <div class="mb-6">
        <a href="/" wire:navigate>
            <!-- Asegúrate de que la ruta a tu logo sea correcta -->
            <img src="{{ asset('img/UNAM.png') }}" alt="Logo UNAM" class="h-20 w-auto"> 
        </a>
    </div>
    <div class="mb-6"> </div>

    <div class="w-full sm:max-w-md px-8 py-10 bg-white shadow-xl overflow-hidden sm:rounded-2xl border-t-4 border-blue-600">

        @if ($errorMessage)
            <div class="mb-4 p-4 bg-red-100 ...">{{ $errorMessage }}</div>
        @endif

        @if ($step == 1)
            <h2 class="text-2xl font-bold text-center ...">Activar Cuenta de Estudiante</h2>
            <p class="text-sm text-center text-gray-500 mb-8">Ingresa tus datos para verificar tu identidad.</p>
            <p class="text-sm text-center text-gray-500 mb-8">Tu correo es tu primer nombre y tus iniciales de tus apellidos, todo junto y en minuscula.</p>

            <form wire:submit="verifyStudent" class="space-y-6">
                {{-- DNI o Código --}}
                <div>
                    <x-input-label for="identificador" value="DNI o Código Universitario" />
                    <x-text-input wire:model="identificador" id="identificador" class="block mt-1 w-full ..." type="text" required autofocus />
                    <x-input-error :messages="$errors->get('identificador')" class="mt-2 ..." />
                </div>

                {{-- Correo Institucional --}}
                <div>
                    <x-input-label for="email" value="Correo Institucional" />
                    <x-text-input wire:model="email" id="email" class="block mt-1 w-full ..." type="email" required placeholder="tu.correo@unam.edu.pe"/>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 ..." />
                </div>

                <div class="mt-6">
                    <x-primary-button type="submit" class="w-full justify-center py-3 px-4 
                                         bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 
                                         text-white font-semibold rounded-lg shadow-md
                                         focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500
                                         transition duration-300 transform hover:scale-105" 
                                         wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="verifyStudent">Verificar Datos</span>
                        <span wire:loading wire:target="verifyStudent">Verificando...</span>
                    </x-primary-button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm"> </div>

        @elseif ($step == 2 && $estudiante)
            {{-- Mensaje de bienvenida con datos automáticos --}}
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">¡Hola, {{ $estudiante->nombre }}!</h2>
            <p class="text-sm text-center text-gray-500">Tu correo <span class="font-medium">{{ $estudiante->email }}</span> ha sido verificado.</p>
            <p class="text-sm text-center text-gray-500 mb-8">Ahora crea una contraseña segura para tu cuenta.</p>

            <form wire:submit="createAccount" class="space-y-6">
                {{-- Contraseña --}}
                <div>
                    <x-input-label for="password" value="Nueva Contraseña" />
                    <x-text-input wire:model="password" id="password" class="block mt-1 w-full ..." type="password" required autocomplete="new-password" placeholder="Mínimo 8 caracteres"/>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 ..." />
                </div>

                {{-- Confirmar Contraseña --}}
                <div>
                    <x-input-label for="password_confirmation" value="Confirmar Contraseña" />
                    <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full ..." type="password" required autocomplete="new-password"/>
                    {{-- No mostramos error específico aquí, 'confirmed' lo maneja arriba --}}
                </div>

                <div class="mt-6">
                     <x-primary-button type="submit" class="w-full justify-center py-3 bg-green-600 hover:bg-green-700" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="createAccount">Activar Cuenta y Entrar</span>
                        <span wire:loading wire:target="createAccount">Activando...</span>
                    </x-primary-button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm"> </div>
        @endif

    </div> </div>