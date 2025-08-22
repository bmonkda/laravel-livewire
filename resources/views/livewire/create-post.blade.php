<div>
    {{-- <h1>usuario: {{$name }} correo: {{$email}}</h1> --}}
    {{-- <x-input type="text" wire:model='name' /> --}}
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 xl:grid-cols-6">
        <flux:input type="text" wire:model.live="name"/>

        <flux:button variant="primary" wire:click="save">
            Save 
        </flux:button>
    </div>

    {{$name}}
</div>
