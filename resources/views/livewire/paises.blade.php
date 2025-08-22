<div>

    <form class="mb-4" wire:submit="save">
        <flux:input class="mb-4" placeholder="Ingrese un país" 
        wire:model="pais" 
        wire:keydown.space='increment'/>
        <div class="mb-2">
            {{$pais}}
        </div>
        <flux:button type="submit">
            Enviar
        </flux:button>
    </form>

    <ul class="list-disc list-inside space-y-2">
        @foreach ($paises as $index => $pais)
            {{-- Añadir wire:key a la etiqueta de apertura del primer elemento dentro del bucle --}}
            {{-- Esto asegura que Livewire pueda hacer un seguimiento de diferentes elementos en el bucle cuando el bucle cambia. --}}
            <li wire:key='pais-{{$index}}'>
                <!-- Añadir evento mouseenter para cambiar el valor de active -->
                <span wire:mouseenter='changeActive("{{$pais}}")'>
                    ({{$index}}) {{$pais}}
                </span>

                <!-- Mostrar el mismo valor del wire:key -->
                <span class="text-gray-500 text-sm">
                    key = pais-{{ $index }}
                </span>

                <flux:button variant="danger" class="ml-2" wire:click='delete({{$index}})'>
                    -
                </flux:button>
            </li>
        @endforeach
    </ul>

    {{ $active }}
    
    {{ $count }}
    
</div>
