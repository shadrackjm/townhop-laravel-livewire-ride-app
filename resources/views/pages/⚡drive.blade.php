<?php

use App\Actions\UpdateTripStatus;
use App\Enums\TripStatus;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Drive')] class extends Component {
    public bool $online = false;

    public function mount(): void
    {
        $this->online = $this->profile->is_online;
    }

    #[Computed]
    public function profile()
    {
        return auth()->user()->driverProfile;
    }

    #[Computed]
    public function currentTrip()
    {
        return auth()->user()->ridesDriven()
            ->whereIn('status', [TripStatus::Accepted, TripStatus::InProgress])
            ->with(['rider', 'pickup', 'dropoff'])
            ->latest()
            ->first();
    }

    public function updatedOnline(bool $online): void
    {
        if (! $this->profile->isApproved()) {
            $this->online = false;
            $this->addError('online', 'Your documents are still waiting for approval.');

            return;
        }

        $this->profile->update(['is_online' => $online]);
    }

    public function startTrip(UpdateTripStatus $updateTripStatus): void
    {
        $this->authorize('drive', $this->currentTrip);

        $updateTripStatus->handle($this->currentTrip, TripStatus::InProgress);

        unset($this->currentTrip);
    }

    public function completeTrip(UpdateTripStatus $updateTripStatus): void
    {
        $this->authorize('drive', $this->currentTrip);

        $updateTripStatus->handle($this->currentTrip, TripStatus::Completed);

        unset($this->currentTrip);
    }

    // the requests list tells this page when the driver took a ride
    #[On('trip-accepted')]
    public function refreshTrip(): void
    {
        unset($this->currentTrip);
    }
};
?>

<div class="mx-auto w-full max-w-3xl space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <flux:heading size="xl">Hi, {{ auth()->user()->name }}</flux:heading>
            <flux:text>{{ $this->profile->car }} · {{ $this->profile->plate }}</flux:text>
        </div>

        <flux:field variant="inline">
            <flux:label>{{ __('Online') }}</flux:label>
            <flux:switch wire:model.live="online" />
        </flux:field>
    </div>

    <flux:error name="online" />

    @if ($this->currentTrip)
        <flux:card class="space-y-4">
            @if ($this->currentTrip->status === TripStatus::Accepted)
                <flux:badge color="sky">{{ __('Head to the pickup') }}</flux:badge>
                <flux:heading size="lg">Pick up {{ $this->currentTrip->rider->name }} at {{ $this->currentTrip->pickup->name }}</flux:heading>
                <flux:text>
                    Then drive to {{ $this->currentTrip->dropoff->name }} · {{ $this->currentTrip->distance_miles }} miles · {{ $this->currentTrip->fare() }}
                </flux:text>
                <flux:button variant="primary" wire:click="startTrip">{{ __('Start trip') }}</flux:button>
            @else
                <flux:badge color="emerald">{{ __('On the trip') }}</flux:badge>
                <flux:heading size="lg">Drive {{ $this->currentTrip->rider->name }} to {{ $this->currentTrip->dropoff->name }}</flux:heading>
                <flux:text>{{ $this->currentTrip->distance_miles }} miles · {{ $this->currentTrip->fare() }}</flux:text>
                <flux:button variant="primary" wire:click="completeTrip">{{ __('Complete trip') }}</flux:button>
            @endif
            <flux:error name="trip" />
        </flux:card>
    @elseif ($online)
        <livewire:open-requests />
    @else
        <flux:callout icon="moon" :heading="__('You are offline')">
            <flux:callout.text>{{ __('Switch on Online to see ride requests near you.') }}</flux:callout.text>
        </flux:callout>
    @endif
</div>
