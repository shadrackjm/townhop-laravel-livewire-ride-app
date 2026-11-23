<?php

use App\Models\Place;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Book a ride')] class extends Component {
    #[Computed]
    public function places()
    {
        return Place::orderBy('name')->get(['id', 'name', 'area', 'lat', 'lng']);
    }
};
?>

<div class="flex h-full flex-1 flex-col gap-6 lg:flex-row">
    <div class="w-full space-y-4 lg:w-96">
        <flux:heading size="xl">Where to?</flux:heading>
        <flux:text>Townhop takes you anywhere in Chicago. Pick a pickup point and a destination.</flux:text>
    </div>

    {{-- wire:ignore: Livewire never touches this part of the page, so it cannot remove the map when it updates --}}
    <div wire:ignore class="flex-1 self-start overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700"
        x-data="rideMap(@js([
            'tileUrl' => config('services.map.tile_url'),
            'attribution' => config('services.map.attribution'),
            'places' => $this->places,
        ]))">
        <div x-ref="map" class="h-[600px] w-full"></div>
    </div>
</div>
