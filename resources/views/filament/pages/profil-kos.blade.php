<x-filament-panels::page>

    <form wire:submit="save">

        {{ $this->form }}

        <div
            style="display:flex;
                   justify-content:flex-end;
                   align-items:center;
                   flex-wrap:wrap;
                   gap:12px;
                   margin-top:24px;"
        >

            <x-filament::button
                tag="a"
                href="{{ \App\Models\KostProfile::current()->googleMapsUrl() }}"
                target="_blank"
                rel="noopener noreferrer"
                color="gray"
                icon="heroicon-o-map-pin"
            >
                Lihat Google Maps
            </x-filament::button>

            <x-filament::button
                type="submit"
                icon="heroicon-o-check-circle"
                wire:loading.attr="disabled"
                wire:target="save"
            >
                Simpan Perubahan
            </x-filament::button>

        </div>

    </form>

</x-filament-panels::page>
