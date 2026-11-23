<?php

use App\Models\Trip;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Your trip')] class extends Component {
    public Trip $trip;

    public function mount(Trip $trip): void
    {
        $this->authorize('view', $trip);

        $this->trip = $trip->load(['pickup', 'dropoff', 'driver.driverProfile']);
    }

    // Laravel Echo listens on this trip's private channel; when a driver accepts, the page updates by itself
    #[On('echo-private:trips.{trip.id},TripAccepted')]
    public function refreshTrip(): void
    {
        $this->trip->refresh()->load(['pickup', 'dropoff', 'driver.driverProfile']);
    }
};
?>

<div class="flex h-full flex-1 flex-col gap-6 lg:flex-row">
    <div class="w-full space-y-6 lg:w-96">
        <div class="space-y-3">
            <flux:badge :color="$trip->status->color()" size="lg">{{ $trip->status->label() }}</flux:badge>
            <flux:heading size="xl">{{ $trip->pickup->name }} to {{ $trip->dropoff->name }}</flux:heading>
            <flux:text>{{ $trip->ride_type->label() }} · {{ $trip->distance_miles }} miles · {{ $trip->fare() }}</flux:text>
        </div>

        @if ($trip->driver)
            <flux:card class="flex items-center gap-4">
                <flux:avatar :name="$trip->driver->name" :initials="$trip->driver->initials()" />
                <div>
                    <flux:heading>{{ $trip->driver->name }}</flux:heading>
                    <flux:text>{{ $trip->driver->driverProfile->car }} · {{ $trip->driver->driverProfile->plate }}</flux:text>
                </div>
            </flux:card>
        @else
            <flux:card class="flex items-center gap-3">
                <flux:icon.loading class="text-zinc-500" />
                <flux:text>We are finding a driver near {{ $trip->pickup->name }}.</flux:text>
            </flux:card>
        @endif
    </div>

    <div wire:ignore class="flex-1 self-start overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700"
        x-data="tripMap(@js([
            'tileUrl' => config('services.map.tile_url'),
            'attribution' => config('services.map.attribution'),
            'tripId' => $trip->id,
            'car' => $trip->driver?->driverProfile->only('lat', 'lng'),
            'from' => $trip->pickup->only('name', 'lat', 'lng'),
            'to' => $trip->dropoff->only('name', 'lat', 'lng'),
        ]))">
        <div x-ref="map" class="h-[600px] w-full"></div>
    </div>
</div>
