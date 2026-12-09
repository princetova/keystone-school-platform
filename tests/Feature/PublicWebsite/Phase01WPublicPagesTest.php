<?php

namespace Tests\Feature\PublicWebsite;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class Phase01WPublicPagesTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('publicPageProvider')]
    public function test_approved_public_pages_are_available(string $uri, string $component): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component($component));
    }

    /** @return array<string, array{string, string}> */
    public static function publicPageProvider(): array
    {
        return [
            'discovery' => ['/', 'Welcome'],
            'the school' => ['/the-school', 'public/TheSchool'],
            'academics' => ['/academics', 'public/Academics'],
            'student life' => ['/school-life', 'public/SchoolLifeIndex'],
            'admissions' => ['/admissions', 'public/Admissions'],
            'news and events' => ['/news', 'public/NewsEventsIndex'],
            'alumni' => ['/alumni', 'public/Alumni'],
        ];
    }

    public function test_admissions_uses_existing_public_applicant_authentication(): void
    {
        $this->get('/register')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/admissions/interest')->assertRedirect('/login');
    }

    public function test_phase_01w_approved_media_is_present_and_readable(): void
    {
        $assets = [
            'keystone-crest.png',
            'students-studio.webp',
            'digital-learners.webp',
            'student-life-editorial-hero.png',
            'keystone-admissions-building.webp',
            'branding/Director_and_Proprietress_4K.webp',
            'keystone-admissions-people/01-christine.png',
            'school-life/81-joy-in-the-courtyard.png',
            'school-life/PHOTO_MANIFEST.json',
        ];

        foreach ($assets as $asset) {
            $this->assertFileIsReadable(public_path("media/phase01w/{$asset}"));
        }
    }
}
