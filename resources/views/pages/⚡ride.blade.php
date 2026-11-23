<?php

use App\Enums\RideType;
use App\Livewire\Forms\BookingForm;
use App\Models\Place;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Book a ride')] class extends Component {
    public BookingForm $form;

    #[Computed]
    public function places()
    {
        return Place::orderBy('name')->get(['id', 'name', 'area', 'lat', 'lng']);
    }

    // check a field as soon as the rider changes it
    public function updated(string $property): void
    {
        $this->validateOnly($property);
    }

    public function request(): void
    {
        $this->form->validate();
    }
};
?>

<div class="flex h-full flex-1 flex-col gap-6 lg:flex-row">
    <div class="w-full space-y-6 lg:w-96">
        <div class="space-y-2">
            <flux:heading size="xl">Where to?</flux:heading>
            <flux:text>Townhop takes you anywhere in Chicago. Pick a pickup point and a destination.</flux:text>
        </div>

        <form wire:submit="request" class="space-y-5">
            <flux:select wire:model.live="form.pickup_place_id" :label="__('Pickup')">
                <flux:select.option value="">Where are you?</flux:select.option>
                @foreach ($this->places as $place)
                    <flux:select.option :value="$place->id">{{ $place->name }} · {{ $place->area }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model.live="form.dropoff_place_id" :label="__('Drop-off')">
                <flux:select.option value="">Where to?</flux:select.option>
                @foreach ($this->places as $place)
                    <flux:select.option :value="$place->id">{{ $place->name }} · {{ $place->area }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:radio.group wire:model.live="form.ride_type" :label="__('Ride')" variant="cards" class="flex-col sm:flex-row">
                @foreach (RideType::cases() as $type)
                    <flux:radio :value="$type->value" :label="$type->label()" :description="'Up to '.$type->seats().' people'" />
                @endforeach
            </flux:radio.group>

            <flux:button type="submit" variant="primary" class="w-full">{{ __('Request ride') }}</flux:button>
        </form>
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
