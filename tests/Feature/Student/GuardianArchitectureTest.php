<?php

use App\Models\GuardianRecord;
use App\Models\GuardianStudentLink;
use App\Models\StudentRecord;
use App\Models\User;

function guardianStudentRecord(): StudentRecord
{
    return StudentRecord::create([
        'student_reference' => 'KS/KJ/26/0001',
        'first_name' => 'Linked',
        'last_name' => 'Student',
        'registration_number' => 'KS/KJ/26/0001',
        'admission_section' => 'junior',
        'admission_year' => 2026,
        'registration_sequence' => 1,
        'parent_registered_phone' => '08012345678',
        'name' => 'Linked Student',
        'email' => 'linked.student@example.test',
        'verified_at' => now(),
    ]);
}

it('requires a verified active guardian link before authorizing student access', function () {
    $student = guardianStudentRecord();
    $guardianUser = User::factory()->create();
    $guardian = GuardianRecord::create([
        'user_id' => $guardianUser->id,
        'first_name' => 'Verified',
        'last_name' => 'Guardian',
        'registered_phone' => '08012345678',
        'verified_at' => now(),
    ]);

    expect($guardianUser->can('view', $guardian))->toBeTrue()
        ->and($guardianUser->can('viewAsGuardian', $student))->toBeFalse();

    $link = GuardianStudentLink::create([
        'guardian_record_id' => $guardian->id,
        'student_record_id' => $student->id,
        'authorized_at' => now(),
    ]);

    expect($guardianUser->can('viewAsGuardian', $student))->toBeTrue();

    $link->update(['revoked_at' => now()]);

    expect($guardianUser->can('viewAsGuardian', $student))->toBeFalse();
});

it('never treats a registration number or matching phone as guardian authorization', function () {
    $student = guardianStudentRecord();
    $unlinkedUser = User::factory()->create();
    GuardianRecord::create([
        'user_id' => $unlinkedUser->id,
        'first_name' => 'Unlinked',
        'last_name' => 'Guardian',
        'registered_phone' => $student->parent_registered_phone,
        'verified_at' => now(),
    ]);

    expect($unlinkedUser->can('viewAsGuardian', $student))->toBeFalse();
    $this->actingAs($unlinkedUser)->get('/student')->assertForbidden();
});
