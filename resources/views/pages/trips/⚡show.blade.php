<?php

use App\Actions\UpdateTripStatus;
use App\Enums\TripStatus;
use App\Models\Trip;
use Illuminate\Support\Facades\Validator;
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

    // Laravel Echo listens on this trip's private channel; when something happens, the page updates by itself
    #[On('echo-private:trips.{trip.id},TripAccepted')]
    #[On('echo-private:trips.{trip.id},TripStatusChanged')]
    public function refreshTrip(): void
    {
        $this->trip->refresh()->load(['pickup', 'dropoff', 'driver.driverProfile']);
    }

    public function cancel(UpdateTripStatus $updateTripStatus): void
    {
        $this->authorize('cancel', $this->trip);

        $updateTripStatus->handle($this->trip, TripStatus::Cancelled);

        $this->refreshTrip();
    }

    public function rate(int $stars): void
    {
        $this->authorize('rate', $this->trip);

        Validator::make(['stars' => $stars], ['stars' => ['integer', 'between:1,5']])->validate();

        $this->trip->update(['rating' => $stars]);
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
        @elseif ($trip->status === TripStatus::Requested)
            <flux:card class="flex items-center gap-3">
                <flux:icon.loading class="text-zinc-500" />
                <flux:text>We are finding a driver near {{ $trip->pickup->name }}.</flux:text>
            </flux:card>
        @endif

        <flux:error name="trip" />

        @can('cancel', $trip)
            <flux:button variant="danger" class="w-full" wire:click="cancel" wire:confirm="Cancel this ride?">
                {{ __('Cancel ride') }}
            </flux:button>
        @endcan

        @if ($trip->status === TripStatus::Completed)
            <flux:card class="space-y-3">
                @if ($trip->rating)
                    <flux:heading>Thanks! You gave {{ $trip->driver->name }} {{ $trip->rating }} stars.</flux:heading>
                @else
                    <flux:heading>How was your ride with {{ $trip->driver->name }}?</flux:heading>
                    <div class="flex gap-1">
                        @foreach (range(1, 5) as $stars)
                            <flux:button variant="ghost" icon="star" wire:click="rate({{ $stars }})" :aria-label="$stars.' stars'" />
                        @endforeach
                    </div>
                @endif
            </flux:card>
        @endif

        @unless ($trip->status->isActive())
            <flux:button :href="route('ride')" wire:navigate class="w-full">{{ __('Book another ride') }}</flux:button>
        @endunless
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
