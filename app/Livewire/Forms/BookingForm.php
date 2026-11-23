<?php

namespace App\Livewire\Forms;

use App\Enums\RideType;
use Illuminate\Validation\Rule;
use Livewire\Form;

// The booking form's fields and rules in one class, so the page stays small and other pages can reuse it
class BookingForm extends Form
{
    public ?int $pickup_place_id = null;

    public ?int $dropoff_place_id = null;

    public string $ride_type = 'standard';

    protected function rules(): array
    {
        return [
            'pickup_place_id' => ['required', 'exists:places,id'],
            'dropoff_place_id' => ['required', 'exists:places,id', 'different:pickup_place_id'],
            'ride_type' => ['required', Rule::enum(RideType::class)],
        ];
    }

    protected function messages(): array
    {
        return [
            'pickup_place_id.required' => 'Choose where we pick you up.',
            'dropoff_place_id.required' => 'Choose where you are going.',
            'dropoff_place_id.different' => 'Your destination must be different from your pickup point.',
        ];
    }
}
