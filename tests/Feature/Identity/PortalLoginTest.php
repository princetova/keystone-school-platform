<?php

use App\Models\AdmissionsApplicantProfile;
use App\Models\StudentRecord;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('serves the real Keystone login endpoint as a guest', function () {
    $this->get('/login')->assertOk();
});

it('authenticates through the existing Laravel Fortify POST login route', function () {
    $user = User::factory()->create([
        'password' => Hash::make('SafeExamplePassword#2026'),
    ]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'SafeExamplePassword#2026',
        'remember' => false,
    ])->assertSessionHasNoErrors()->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);
});

it('routes a verified applicant to the private admissions account after login', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
        'password' => Hash::make('SafeExamplePassword#2026'),
    ]);
    AdmissionsApplicantProfile::create(['user_id' => $user->id]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'SafeExamplePassword#2026',
    ])->assertSessionHasNoErrors()->assertRedirect('/admissions/account');

    $this->assertAuthenticatedAs($user);
});

it('routes an unverified applicant through the verification prompt', function () {
    $user = User::factory()->unverified()->create([
        'password' => Hash::make('SafeExamplePassword#2026'),
    ]);
    AdmissionsApplicantProfile::create(['user_id' => $user->id]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'SafeExamplePassword#2026',
    ])->assertRedirect('/admissions/account');

    $this->get('/admissions/account')->assertRedirect(route('verification.notice'));
});

it('routes an activated student to the authorized student portal after login', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
        'password' => Hash::make('SafeExamplePassword#2026'),
    ]);
    StudentRecord::create([
        'student_reference' => 'KBS-STUDENT-LOGIN',
        'name' => $user->name,
        'email' => $user->email,
        'verified_at' => now(),
        'user_id' => $user->id,
        'activated_at' => now(),
    ]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'SafeExamplePassword#2026',
    ])->assertSessionHasNoErrors()->assertRedirect('/student');

    $this->assertAuthenticatedAs($user);
});

it('rejects an incorrect password without authenticating', function () {
    $user = User::factory()->create([
        'password' => Hash::make('SafeExamplePassword#2026'),
    ]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'WrongPassword#2026',
    ])->assertSessionHasErrors();

    $this->assertGuest();
});

it('does not expose the existing application dashboard to guests', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

it('logs out an authenticated session via the existing endpoint', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->post('/logout')->assertRedirect();
    $this->assertGuest();
});
