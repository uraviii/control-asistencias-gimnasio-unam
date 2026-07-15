<?php

namespace App\Livewire\Users;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;

class UserTable extends Component
{
    use WithPagination;

    // --- Filtros y Tabla ---
    public $search = '';
    public $perPage = 10;
    public $filterActive = '1'; // Renombrado para no chocar con el campo del form
    public $filterRole = '2';   // Renombrado para no chocar con el campo del form

    // --- Propiedades del Modal (Alpine) ---
    public $showModal = false;
    public $isEditing = false;
    
    // --- Campos del Formulario ---
    public $usuario_id;
    public $name, $email, $role_id, $password, $password_confirmation;
    public $is_active = 1; // Valor por defecto para nuevos

    // --- Datos Maestros ---
    public $allRoles = [];

    public function mount()
    {
        // Cargamos roles (Admin y Entrenador, excluyendo Estudiante si así lo deseas)
        // Ajusta el WhereIn según tus IDs reales
        $this->allRoles = Role::whereIn('id', [1, 2])->get();
    }

    public function render()
    {
        $usuarios = User::query()
            ->with('role')
            ->when($this->search, function ($query) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhereHas('role', function (Builder $qr) {
                          $qr->where('nombre', 'like', '%' . $this->search . '%');
                      });
                });
            })
            ->when($this->filterActive !== '', function ($query) {
                $query->where('is_active', $this->filterActive);
            })
            ->when($this->filterRole, function ($query) {
                $query->where('role_id', $this->filterRole);
            })
            ->orderBy('id', 'asc')
            ->paginate($this->perPage);

        return view('livewire.users.user-table', [
            'usuarios' => $usuarios
        ])->layout('layouts.app');
    }

    // --- Lógica del Modal ---

    public function create()
    {
        $this->resetInputFields();
        $this->isEditing = false;
        $this->showModal = true; // Abre modal Alpine
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        $this->usuario_id = $user->id;
        $this->name       = $user->name;
        $this->email      = $user->email;
        $this->role_id    = $user->role_id;
        $this->is_active  = $user->is_active;
        
        // IMPORTANTE DE SEGURIDAD: 
        // NO asignamos $this->password = $user->password.
        // Dejamos el campo vacío para que el usuario decida si cambiarla o no.
        $this->password = ''; 
        $this->password_confirmation = '';

        $this->resetValidation();
        $this->isEditing = true;
        $this->showModal = true;
    }

    public function save()
    {
        // Reglas dinámicas para password
        $passwordRules = $this->isEditing 
            ? ['nullable', 'min:8', 'confirmed'] // Si edita, puede ser nula (no cambia)
            : ['required', 'min:8', 'confirmed']; // Si crea, es obligatoria

        $this->validate([
            'name'      => 'required|string|max:255',
            'email'     => ['required', 'email', Rule::unique('users')->ignore($this->usuario_id)],
            'role_id'   => 'required|exists:roles,id',
            'is_active' => 'required|boolean',
            'password'  => $passwordRules,
        ]);

        $data = [
            'name'      => $this->name,
            'email'     => $this->email,
            'role_id'   => $this->role_id,
            'is_active' => $this->is_active,
        ];

        // Solo hasheamos si el usuario escribió algo en el campo password
        if (!empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        User::updateOrCreate(['id' => $this->usuario_id], $data);

        $this->showModal = false; // Cierra modal
        
        // Limpiamos contraseña de la memoria inmediatamente por buena práctica
        $this->password = ''; 
        $this->password_confirmation = '';

        $msj = $this->usuario_id ? 'Usuario actualizado.' : 'Usuario creado.';
        $this->dispatch('swal', title: $msj, icon: 'success');
    }

    public function deleteRow($id)
    {
        // Evitar que se borre a sí mismo o al Admin principal (ID 1) si es regla de negocio
        if($id == 1) return; 
        
        User::find($id)?->delete();
        $this->dispatch('swal', title: 'Usuario eliminado.', icon: 'success');
    }

    private function resetInputFields()
    {
        $this->reset(['usuario_id', 'name', 'email', 'role_id', 'password', 'password_confirmation', 'is_active']);
        $this->is_active = 1; // Default
        $this->role_id = 2;   // Default Entrenador
        $this->resetValidation();
    }
}