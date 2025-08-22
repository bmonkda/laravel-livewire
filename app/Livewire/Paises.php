<?php

namespace App\Livewire;

use Livewire\Component;

class Paises extends Component
{
    public $paises = [
        'Venezuela',
        'Colombia',
        'Peru',
    ];

    public $pais;

    public $active;
    
    public $count = 0;

    public function save() {
        // agregar un nuevo pais al array paises a traves de metodo php
        array_push($this->paises, $this->pais);
        // Limpiar el campo de entrada de dos maneras
        // $this->pais = '';
        $this->reset(['pais']);
    }

    public function delete($index){
        // Eliminar un país del array paises con el método unset de php indicando el índice
        unset($this->paises[$index]);
        // Reindexar el array para evitar problemas con los índices
        $this->paises = array_values($this->paises);
    }

    public function changeActive($pais){
        $this->active = $pais;
    }

    public function increment(){
        $this->count++;
    }
    
    public function render()
    {
        return view('livewire.paises');
    }

    
}
