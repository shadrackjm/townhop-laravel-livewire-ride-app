<?php

use App\Actions\RequestRide;
use App\Enums\RideType;
use App\Enums\TripStatus;
use App\Livewire\Forms\BookingForm;
use App\Models\Place;
use App\Models\Trip;
use App\Services\FareCalculator;
use Illuminate\Support\Number;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Book a ride')] class extends Component {
    public BookingForm $form;

    public function mount(): void
    {
        $this->authorize('create', Trip::class);

        // a rider with a ride on the way goes straight to it
        $active = auth()->user()->ridesTaken()->whereIn('status', TripStatus::active())->latest()->first();

        if ($active) {
            $this->redirectRoute('trips.show', $active, navigate: true);
        }
    }

    #[Computed]
    public function places()
    {
        return Place::orderBy('name')->get(['id', 'name', 'area', 'lat', 'lng']);
    }

    // the price, worked out again only when the page needs it, and at most once per request
    #[Computed]
    public function estimate(): ?array
    {
        $from = $this->places->find($this->form->pickup_place_id);
        $to = $this->places->find($this->form->dropoff_place_id);
        $type = RideType::tryFrom($this->form->ride_type);

        if (! $from || ! $to || ! $type || $from->is($to)) {
            return null;
        }

        $fares = app(FareCalculator::class);
        $miles = $fares->miles($from, $to);

        return [
            'miles' => $miles,
            'minutes' => $fares->minutes($miles),
            'fare' => Number::currency($fares->fareCents($type, $miles) / 100, 'USD'),
        ];
    }

    // check a field as soon as the rider changes it
    public function updated(string $property): void
    {
        $this->validateOnly($property);
    }

    public function request(RequestRide $requestRide): void
    {
        $this->authorize('create', Trip::class);
        $this->form->validate();

        $trip = $requestRide->handle(
            auth()->user(),
            $this->places->find($this->form->pickup_place_id),
            $this->places->find($this->form->dropoff_place_id),
            RideType::from($this->form->ride_type),
        );

        $this->redirectRoute('trips.show', $trip, navigate: true);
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

            @if ($this->estimate)
                <flux:card class="space-y-1" wire:loading.class="opacity-50">
                    <flux:text>About {{ $this->estimate['miles'] }} miles · {{ $this->estimate['minutes'] }} min</flux:text>
                    <flux:heading size="xl">{{ $this->estimate['fare'] }}</flux:heading>
                    <flux:text class="text-xs">Estimated price. You pay the price you see.</flux:text>
                </flux:card>
            @endif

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
