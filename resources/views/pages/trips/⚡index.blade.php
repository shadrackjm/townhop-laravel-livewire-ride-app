<?php

use App\Enums\TripStatus;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('My trips')] class extends Component {
    use WithPagination;

    // #[Url]: the filter lives in the address, so a refresh or a shared link keeps it
    #[Url]
    public string $status = '';

    #[Url]
    public string $search = '';

    // a new filter starts again at page 1
    public function updated(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function trips()
    {
        return auth()->user()->ridesTaken()
            ->with(['pickup', 'dropoff', 'driver'])
            ->when($this->status, fn ($query) => $query->where('status', $this->status))
            ->when($this->search, fn ($query) => $query->where(fn ($query) => $query
                ->whereRelation('pickup', 'name', 'like', "%{$this->search}%")
                ->orWhereRelation('dropoff', 'name', 'like', "%{$this->search}%")))
            ->latest()
            ->paginate(8);
    }
};
?>

<div class="space-y-6">
    <flux:heading size="xl">{{ __('My trips') }}</flux:heading>

    <div class="flex flex-col gap-4 sm:flex-row">
        <flux:input wire:model.live.debounce.400ms="search" icon="magnifying-glass" placeholder="Search a place..." class="sm:max-w-xs" />

        <flux:select wire:model.live="status" class="sm:max-w-48">
            <flux:select.option value="">{{ __('All trips') }}</flux:select.option>
            @foreach (TripStatus::cases() as $case)
                <flux:select.option :value="$case->value">{{ $case->label() }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <flux:table :paginate="$this->trips">
        <flux:table.columns>
            <flux:table.column>{{ __('Date') }}</flux:table.column>
            <flux:table.column>{{ __('Trip') }}</flux:table.column>
            <flux:table.column>{{ __('Driver') }}</flux:table.column>
            <flux:table.column>{{ __('Status') }}</flux:table.column>
            <flux:table.column align="end">{{ __('Price') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @foreach ($this->trips as $trip)
                <flux:table.row :key="$trip->id">
                    <flux:table.cell>{{ $trip->created_at->format('M j, Y') }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:link :href="route('trips.show', $trip)" wire:navigate>{{ $trip->pickup->name }} to {{ $trip->dropoff->name }}</flux:link>
                    </flux:table.cell>
                    <flux:table.cell>{{ $trip->driver?->name ?? '-' }}</flux:table.cell>
                    <flux:table.cell><flux:badge size="sm" :color="$trip->status->color()">{{ $trip->status->label() }}</flux:badge></flux:table.cell>
                    <flux:table.cell align="end">{{ $trip->fare() }}</flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>
</div>
