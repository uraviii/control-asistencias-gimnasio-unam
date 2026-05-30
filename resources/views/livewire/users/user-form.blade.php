<div 
    x-data="{ show: @entangle('showModal') }"
    x-show="show"
    x-on:keydown.escape.window="show = false"
    x-transition:enter="ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    style="display: none;" 
>
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" @click="show = false"></div>

    <div 
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        class="relative bg-white rounded-lg shadow-xl w-full max-w-2xl overflow-hidden"
        @click.outside="show = false"
    >
        <div class="px-6 py-4 bg-gray-50 border-b flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-900">
                {{ $isEditing ? 'Editar Usuario' : 'Nuevo Usuario' }}
            </h3>
            <button @click="show = false" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>

        <form wire:submit.prevent="save">
            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                
                {{-- Nombre --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nombres</label>
                    <input type="text" wire:model="name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700">Correo</label>
                    <input type="email" wire:model="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                {{-- Rol --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700">Rol</label>
                    <select wire:model="role_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        @foreach($RolesAdd as $rol)
                            <option value="{{ $rol->id }}">{{ $rol->nombre }}</option>
                        @endforeach
                    </select>
                    @error('role_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                {{-- Estado --}}
                {{-- <div>
                    <label class="block text-sm font-medium text-gray-700">Estado</label>
                    <select wire:model="is_active" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                    @error('is_active') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div> --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>

                    <button 
                        type="button"
                        wire:click="$set('is_active', {{ $is_active ? 0 : 1 }})"
                        class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors
                            {{ $is_active ? 'bg-blue-600' : 'bg-gray-300' }}">
                        
                        <span 
                            class="inline-block h-5 w-5 transform rounded-full bg-white transition-transform
                                {{ $is_active ? 'translate-x-5' : 'translate-x-1' }}">
                        </span>
                    </button>

                    <span class="ml-3 text-sm text-gray-700">
                        {{ $is_active ? 'Activo' : 'Inactivo' }}
                    </span>

                    @error('is_active')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>



                <div class="sm:col-span-2 border-t pt-4 mt-2">
                    <p class="text-xs text-gray-500 mb-2 font-semibold uppercase">Seguridad</p>
                </div>

                {{-- Contraseña --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700">Contraseña</label>
                    <input type="password" wire:model="password" placeholder="{{ $isEditing ? 'Dejar vacía para no cambiar' : 'Mínimo 8 caracteres' }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                {{-- Confirmación --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700">Confirmar Contraseña</label>
                    <input type="password" wire:model="password_confirmation" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

            </div>

            <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
                <button type="button" @click="show = false" class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Cancelar
                </button>
                <button type="submit" wire:loading.attr="disabled" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50">
                    <span wire:loading.remove wire:target="save">{{ $isEditing ? 'Actualizar' : 'Guardar' }}</span>
                    <span wire:loading wire:target="save">Guardando...</span>
                </button>
            </div>
        </form>
    </div>
</div>