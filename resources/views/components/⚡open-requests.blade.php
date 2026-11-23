<?php

use App\Actions\AcceptTrip;
use App\Enums\TripStatus;
use App\Models\Trip;
use App\Support\Geo;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Component;

// #[Lazy]: the page shows first, and this list loads right after it, in its own request
new #[Lazy] class extends Component {
    #[Computed]
    public function requests()
    {
        $me = auth()->user()->driverProfile;

        return Trip::where('status', TripStatus::Requested)
            ->with(['rider', 'pickup', 'dropoff'])
            ->get()
            ->each(fn (Trip $trip) => $trip->miles_away = round(Geo::miles($me->lat, $me->lng, $trip->pickup->lat, $trip->pickup->lng), 1))
            ->sortBy('miles_away');
    }

    // a new request, or a request another driver took: load the list again
    #[On('echo-private:drivers,TripRequested')]
    #[On('echo-private:drivers,TripAccepted')]
    public function refreshRequests(): void
    {
        unset($this->requests);
    }

    public function accept(int $tripId, AcceptTrip $acceptTrip): void
    {
        $trip = Trip::findOrFail($tripId);

        $this->authorize('accept', $trip);

        $acceptTrip->handle(auth()->user(), $trip);

        $this->dispatch('trip-accepted');
    }

    public function placeholder(): string
    {
        return <<<'HTML'
        <div class="space-y-3">
            <div class="h-28 animate-pulse rounded-xl bg-zinc-100 dark:bg-zinc-700"></div>
            <div class="h-28 animate-pulse rounded-xl bg-zinc-100 dark:bg-zinc-700"></div>
        </div>
        HTML;
    }
};
?>

<div class="space-y-3">
    <flux:heading size="lg">{{ __('Ride requests near you') }}</flux:heading>
    <flux:error name="trip" />

    @forelse ($this->requests as $trip)
        <flux:card wire:key="trip-{{ $trip->id }}" class="flex items-center justify-between gap-4">
            <div class="space-y-1">
                <flux:heading>{{ $trip->pickup->name }} to {{ $trip->dropoff->name }}</flux:heading>
                <flux:text>
                    {{ $trip->rider->name }} · {{ $trip->ride_type->label() }} · {{ $trip->miles_away }} miles away · {{ $trip->fare() }}
                </flux:text>
            </div>

            <flux:button variant="primary" wire:click="accept({{ $trip->id }})">{{ __('Accept') }}</flux:button>
        </flux:card>
    @empty
        <flux:text>{{ __('No ride requests right now. New ones appear here.') }}</flux:text>
    @endforelse
</div>
