<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

test('riders go to the booking page and drivers to the driver app', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))->assertRedirect(route('ride'));

    $this->actingAs(User::factory()->driver()->create())
        ->get(route('dashboard'))->assertRedirect(route('drive'));
});
