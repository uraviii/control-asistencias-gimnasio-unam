<?php

namespace App\Livewire\ModEntrenador\Rutinas;

use Livewire\Component;
use App\Models\Ejercicio;
use Livewire\WithPagination;

class GestionEjercicios extends Component
{
    use WithPagination;

    public $search = '';
    public $ejercicio_id, $nombre, $grupo_muscular, $video_url;
    public $isModalOpen = false;
    public $isEditing = false;

    protected $rules = [
        'nombre' => 'required|min:3',
        'grupo_muscular' => 'required|string',
        'video_url' => 'nullable|url',
    ];

    public function render()
    {
        $ejercicios = Ejercicio::where('nombre', 'like', '%' . $this->search . '%')
                        ->orWhere('grupo_muscular', 'like', '%' . $this->search . '%')
                        ->orderBy('grupo_muscular')
                        ->orderBy('nombre')
                        ->paginate(10);

        return view('livewire.mod-entrenador.rutinas.gestion-ejercicios', [
            'ejercicios' => $ejercicios
        ])->layout('layouts.app');
    }

    public function create()
    {
        $this->resetInputFields();
        $this->isEditing = false;
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $ejercicio = Ejercicio::findOrFail($id);
        $this->ejercicio_id = $id;
        $this->nombre = $ejercicio->nombre;
        $this->grupo_muscular = $ejercicio->grupo_muscular;
        $this->video_url = $ejercicio->video_url;
        
        $this->isEditing = true;
        $this->isModalOpen = true;
    }

    public function store()
    {
        $this->validate();

        Ejercicio::updateOrCreate(['id' => $this->ejercicio_id], [
            'nombre' => $this->nombre,
            'grupo_muscular' => $this->grupo_muscular,
            'video_url' => $this->video_url,
        ]);

        $this->dispatch('swal', title: $this->ejercicio_id ? 'Ejercicio actualizado' : 'Ejercicio creado', icon: 'success');
        $this->closeModal();
        $this->resetInputFields();
    }

    public function delete($id)
    {
        Ejercicio::find($id)->delete();
        $this->dispatch('swal', title: 'Ejercicio eliminado', icon: 'success');
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetValidation();
    }

    private function resetInputFields()
    {
        $this->reset(['nombre', 'grupo_muscular', 'video_url', 'ejercicio_id']);
    }
}