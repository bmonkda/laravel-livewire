<div>
    <flux:button wire:click='decrement'>
            - 
    </flux:button>

    <span class="mx-2">
        {{ $count }}
    </span>

    {{-- puedo enviar un parámetro --}}
    <flux:button wire:click='increment(5)'>
            + 
    </flux:button>
</div>
