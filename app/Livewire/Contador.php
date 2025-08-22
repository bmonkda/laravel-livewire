<!-- app/Livewire/Contador.php -->
<?php

namespace App\Livewire;

use Livewire\Component;

class Contador extends Component
{
    public $count = 0; 

    public function render()
    {
        return view('livewire.contador');
    }

    // Método que incrementa el contador
    // Se le puede pasar un parámetro para incrementar en una cantidad específica
    // Si no se pasa, incrementa en 1 por defecto
    public function increment($cant = 1)
    {
        $this->count+= $cant;
    }
    public function decrement()
    {
        $this->count--;
    }
}
