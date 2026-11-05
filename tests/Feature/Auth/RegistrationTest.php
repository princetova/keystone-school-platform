<?php

namespace Tests\Feature\Auth;

use App\Models\AdmissionsApplicantProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::registration());
    }

    public function test_registration_screen_can_be_rendered()
    {
        $response = $this->get(route('register'));

        $response->assertOk();
    }

    public function test_new_users_can_register()
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'A-secure-applicant-password-2026!',
            'password_confirmation' => 'A-secure-applicant-password-2026!',
            'registration_intent' => 'admissions',
            'applicant_account_acknowledged' => true,
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('admissions.account'));
        $this->assertDatabaseHas(AdmissionsApplicantProfile::class, [
            'user_id' => auth()->id(),
        ]);
    }
}
