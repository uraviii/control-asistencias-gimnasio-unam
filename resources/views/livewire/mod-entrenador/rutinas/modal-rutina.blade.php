@if($isModalOpen)
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 z-50 flex items-center justify-center p-4 transition-opacity">
        <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-md transform transition-all scale-100">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-800">{{ $isEditing ? 'Editar' : 'Crear' }} Rutina</h2>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            <form wire:submit.prevent="store" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nombre</label>
                    <input type="text" wire:model="nombre" placeholder="Ej: Rutina Espalda" class="w-full border-gray-300 rounded-lg">
                    @error('nombre') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div class="flex items-start p-3 bg-blue-50 rounded-lg border border-blue-100">
                    <div class="flex items-center h-5">
                        <input id="is_public" type="checkbox" wire:model="is_public" class="w-4 h-4 text-blue-600 bg-white border-gray-300 rounded focus:ring-blue-500">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="is_public" class="font-medium text-gray-900">Hacer Pública</label>
                        <p class="text-gray-500 text-xs">Visible para todos los estudiantes sin necesidad de asignar.</p>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Descripción</label>
                    <textarea wire:model="descripcion" rows="3" class="w-full border-gray-300 rounded-lg"></textarea>
                </div>
                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" wire:click="closeModal" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Guardar</button>
                </div>
            </form>
        </div>
    </div>
@endif