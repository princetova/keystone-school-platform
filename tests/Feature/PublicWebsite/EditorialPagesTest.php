<?php

use Inertia\Testing\AssertableInertia as Assert;

it('serves the five remaining public editorial destinations without a login', function (string $path, string $key) {
    $this->get($path)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/EditorialPage')
            ->where('page', $key)
            ->etc());
})->with([
    ['/academics/learning-journey', 'learning'],
    ['/boarding', 'boarding'],
    ['/life-at-keystone', 'life'],
    ['/health-and-safety', 'safety'],
    ['/admissions/plan-your-visit', 'visit'],
]);
