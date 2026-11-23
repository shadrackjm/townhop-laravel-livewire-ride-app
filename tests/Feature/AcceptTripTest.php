<?php

use App\Actions\AcceptTrip;
use App\Enums\TripStatus;
use App\Models\DriverProfile;
use App\Models\Trip;
use App\Models\User;
use Database\Seeders\PlaceSeeder;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(PlaceSeeder::class);
    $this->trip = Trip::factory()->create();
});

function onlineDriver(): User
{
    $driver = User::factory()->driver()->create();
    DriverProfile::factory()->for($driver)->onlineAt(41.88, -87.63)->create();

    return $driver;
}

test('an online driver accepts a ride', function () {
    $driver = onlineDriver();

    Livewire::actingAs($driver)
        ->test('open-requests')
        ->call('accept', $this->trip->id)
        ->assertDispatched('trip-accepted');

    expect($this->trip->fresh())
        ->driver_id->toBe($driver->id)
        ->status->toBe(TripStatus::Accepted);
});

test('only one driver gets the ride', function () {
    app(AcceptTrip::class)->handle(onlineDriver(), $this->trip);

    app(AcceptTrip::class)->handle(onlineDriver(), $this->trip);
})->throws(ValidationException::class, 'Another driver already took this ride.');

test('a driver who is not approved cannot accept rides', function () {
    $driver = User::factory()->driver()->create();
    DriverProfile::factory()->for($driver)->notApproved()->onlineAt(41.88, -87.63)->create();

    Livewire::actingAs($driver)
        ->test('open-requests')
        ->call('accept', $this->trip->id)
        ->assertForbidden();
});

test('a trip follows the status rules', function () {
    expect(TripStatus::Requested->canBecome(TripStatus::Accepted))->toBeTrue()
        ->and(TripStatus::Requested->canBecome(TripStatus::Completed))->toBeFalse()
        ->and(TripStatus::Completed->canBecome(TripStatus::Cancelled))->toBeFalse();
});
