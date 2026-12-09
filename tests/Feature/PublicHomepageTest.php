<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PublicHomepageTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_uses_the_welcome_inertia_page(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Welcome'));
    }

    public function test_existing_login_route_remains_available(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_historical_public_media_assets_remain_present(): void
    {
        $assets = [
            'campus-courtyard-portrait.webp',
            'campus-facade-landscape.webp',
            'campus-entrance-portrait.webp',
            'campus-panorama.webp',
            'campus-night-original.webp',
            'crest-extracted-reference.png',
        ];

        foreach ($assets as $asset) {
            $this->assertFileIsReadable(
                public_path("media/keystone/{$asset}"),
            );
        }
    }

    public function test_official_public_crest_is_present(): void
    {
        $crestPath = public_path('media/branding/keystone-crest.png');

        $this->assertFileIsReadable($crestPath);

        [$width, $height, $type] = getimagesize($crestPath);

        $this->assertSame([311, 328], [$width, $height]);
        $this->assertSame(IMAGETYPE_PNG, $type);
    }
}
