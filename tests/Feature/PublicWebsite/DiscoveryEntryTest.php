<?php

use Inertia\Testing\AssertableInertia as Assert;

it('serves the Discovery experience to guests', function (string $path) {
    $this->get($path)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->etc());
})->with(['/', '/discover-keystone']);

it('continues Discovery into the approved school page', function () {
    $this->get('/the-school')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/TheSchool')
            ->etc());
});
