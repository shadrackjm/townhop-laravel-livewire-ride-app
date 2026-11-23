<?php

use App\Enums\TripStatus;
use App\Events\TripRequested;
use App\Models\Place;
use App\Models\Trip;
use App\Models\User;
use Database\Seeders\PlaceSeeder;
use Illuminate\Support\Facades\Event;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(PlaceSeeder::class);
    $this->rider = User::factory()->create();
    $this->unionStation = Place::where('name', 'Union Station')->first();
    $this->navyPier = Place::where('name', 'Navy Pier')->first();
});

test('the destination must be different from the pickup', function () {
    Livewire::actingAs($this->rider)
        ->test('pages::ride')
        ->set('form.pickup_place_id', $this->unionStation->id)
        ->set('form.dropoff_place_id', $this->unionStation->id)
        ->assertHasErrors(['form.dropoff_place_id' => 'different']);
});

test('the rider sees a price before booking', function () {
    Livewire::actingAs($this->rider)
        ->test('pages::ride')
        ->set('form.pickup_place_id', $this->unionStation->id)
        ->set('form.dropoff_place_id', $this->navyPier->id)
        ->assertSee('2.42 miles')
        ->assertSee('$7.00');
});

test('requesting a ride creates the trip and tells the drivers', function () {
    Event::fake([TripRequested::class]);

    Livewire::actingAs($this->rider)
        ->test('pages::ride')
        ->set('form.pickup_place_id', $this->unionStation->id)
        ->set('form.dropoff_place_id', $this->navyPier->id)
        ->call('request')
        ->assertHasNoErrors()
        ->assertRedirect(route('trips.show', Trip::first()));

    expect(Trip::first())
        ->rider_id->toBe($this->rider->id)
        ->status->toBe(TripStatus::Requested)
        ->fare_cents->toBe(700);

    Event::assertDispatched(TripRequested::class);
});

test('a rider cannot book a second ride while one is on the way', function () {
    Trip::factory()->for($this->rider, 'rider')->create();

    Livewire::actingAs($this->rider)
        ->test('pages::ride')
        ->assertRedirect();

    expect(Trip::count())->toBe(1);
});

test('drivers cannot book rides', function () {
    Livewire::actingAs(User::factory()->driver()->create())
        ->test('pages::ride')
        ->assertForbidden();
});

test('a trip is private to its rider and its driver', function () {
    $trip = Trip::factory()->for($this->rider, 'rider')->create();

    $this->actingAs(User::factory()->create())
        ->get(route('trips.show', $trip))
        ->assertForbidden();

    $this->actingAs($this->rider)
        ->get(route('trips.show', $trip))
        ->assertOk();
});
