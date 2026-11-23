<?php

use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Your documents')] class extends Component {
    use WithFileUploads;

    // the file is checked the moment it arrives, before the driver clicks Save
    #[Validate('required|image|max:4096')]
    public $license;

    #[Validate('required|image|max:4096')]
    public $carPhoto;

    public function save(): void
    {
        $this->validate();

        $profile = auth()->user()->driverProfile;

        // the "local" disk is private (storage/app/private): nobody can open these files by guessing a URL
        $folder = "drivers/{$profile->id}";
        $old = [$profile->license_path, $profile->car_photo_path];

        $profile->update([
            'license_path' => $this->license->store($folder, 'local'),
            'car_photo_path' => $this->carPhoto->store($folder, 'local'),
            'approved_at' => null, // new documents are checked again
            'is_online' => false,
        ]);

        // remove the files they replace, so old documents do not pile up
        Storage::disk('local')->delete(array_filter($old));

        $this->reset('license', 'carPhoto');
        session()->flash('status', 'Thanks! We check new documents within one working day.');
    }
};
?>

<div class="mx-auto w-full max-w-3xl space-y-6">
    <div class="space-y-2">
        <flux:heading size="xl">{{ __('Your documents') }}</flux:heading>
        <flux:text>A photo of your driver's license and a photo of your car. We check them before you can drive.</flux:text>
    </div>

    @php($profile = auth()->user()->driverProfile)

    @if ($profile->isApproved())
        <flux:callout icon="check-circle" color="emerald" :heading="__('Approved. You can drive.')" />
    @else
        <flux:callout icon="clock" color="amber" :heading="__('Waiting for approval')" />
    @endif

    @if (session('status'))
        <flux:callout icon="paper-airplane" :heading="session('status')" />
    @endif

    <form wire:submit="save" class="grid gap-6 sm:grid-cols-2">
        <div class="space-y-3">
            <flux:input type="file" wire:model="license" :label="__('Driver\'s license')" accept="image/*" />
            @if ($license && ! $errors->has('license'))
                {{-- temporaryUrl: a preview of the uploaded file before it is saved --}}
                <img src="{{ $license->temporaryUrl() }}" alt="License preview" class="h-44 w-full rounded-lg object-cover">
            @elseif ($profile->license_path)
                <img src="{{ route('driver.documents.show', 'license') }}" alt="Your license" class="h-44 w-full rounded-lg object-cover">
            @endif
        </div>

        <div class="space-y-3">
            <flux:input type="file" wire:model="carPhoto" :label="__('Car photo')" accept="image/*" />
            @if ($carPhoto && ! $errors->has('carPhoto'))
                <img src="{{ $carPhoto->temporaryUrl() }}" alt="Car preview" class="h-44 w-full rounded-lg object-cover">
            @elseif ($profile->car_photo_path)
                <img src="{{ route('driver.documents.show', 'car-photo') }}" alt="Your car" class="h-44 w-full rounded-lg object-cover">
            @endif
        </div>

        <div class="sm:col-span-2">
            <flux:button type="submit" variant="primary" wire:loading.attr="disabled" wire:target="save,license,carPhoto">
                {{ __('Save documents') }}
            </flux:button>
            <flux:text wire:loading wire:target="license,carPhoto" class="ms-3 inline">{{ __('Uploading...') }}</flux:text>
        </div>
    </form>
</div>
