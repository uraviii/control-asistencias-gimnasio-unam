<?php

namespace App\Livewire\Users;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class UserTable extends Component
{
    use WithPagination;

    public $search = ''; // Búsqueda general
    public $perPage = 10; // Número de usuarios por página
    public $isActive = '1'; // Filtro de estado (activos/inactivos)

    protected $listeners = ['refreshTable' => '$refresh', 'deleteRow' => 'deleteRow'];

    public function render()
    {
        $usuarios = User::query()
            ->with('role') 
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    // ¡CORREGIDO! Busca en el *nombre* del rol, no en el ID
                    ->orWhereHas('role', function (Builder $q) {
                        $q->where('nombre', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->isActive !== '', function ($query) {
                $query->where('is_active', $this->isActive);
            })
            ->orderBy('id', 'asc')
            ->paginate($this->perPage);

        return view('livewire.users.user-table', compact('usuarios'))->layout('layouts.app');
    }


    public function deleteRow($id)
    {
        User::find($id)?->delete();
        $this->dispatch('refreshTable');
        // Despacha una alerta (opcional pero recomendado)
        $this->dispatch('swal', title: 'Usuario eliminado.', icon: 'success');
    }
}
