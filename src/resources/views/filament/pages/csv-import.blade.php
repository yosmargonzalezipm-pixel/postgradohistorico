<x-filament-panels::page>
    <x-filament-panels::form wire:submit="import">
        {{ $this->form }}

        <div class="flex justify-end">
            <x-filament::button type="submit">
                Importar CSV
            </x-filament::button>
        </div>
    </x-filament-panels::form>
</x-filament-panels::page>
