<?php

use App\Exceptions\RegistrationSequenceExhausted;
use App\Models\StudentRecord;
use App\Support\StudentRegistrationNumber;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Concurrency;
use Illuminate\Support\Facades\DB;

function concurrentRegistrationAllocationTask(string $database): Closure
{
    return static function () use ($database): array {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => $database,
        ]);
        DB::purge('sqlite');
        DB::connection('sqlite')->statement('PRAGMA busy_timeout = 10000');

        return app(StudentRegistrationNumber::class)->allocate('junior', 2026);
    };
}

it('validates only canonical junior and senior registration-number formats', function () {
    expect(StudentRegistrationNumber::isValid('KS/KJ/26/0001'))->toBeTrue()
        ->and(StudentRegistrationNumber::isValid('ks/ks/26/9999'))->toBeTrue()
        ->and(StudentRegistrationNumber::isValid('KS/KP/26/0001'))->toBeFalse()
        ->and(StudentRegistrationNumber::isValid('KS/KJ/2026/0001'))->toBeFalse()
        ->and(StudentRegistrationNumber::isValid('KS/KJ/26/1'))->toBeFalse();
});

it('enforces registration number and sequence uniqueness in the database', function () {
    $base = [
        'first_name' => 'First',
        'last_name' => 'Student',
        'admission_section' => 'junior',
        'admission_year' => 2026,
        'registration_sequence' => 1,
        'parent_registered_phone' => '08012345678',
        'name' => 'First Student',
        'email' => 'first@example.test',
        'verified_at' => now(),
    ];

    StudentRecord::create($base + [
        'student_reference' => 'KS/KJ/26/0001',
        'registration_number' => 'KS/KJ/26/0001',
    ]);

    expect(fn () => StudentRecord::create(array_merge($base, [
        'student_reference' => 'LEGACY-SECOND',
        'registration_number' => 'KS/KJ/26/0001',
        'registration_sequence' => 2,
        'email' => 'second@example.test',
    ])))->toThrow(QueryException::class);

    expect(fn () => StudentRecord::create(array_merge($base, [
        'student_reference' => 'LEGACY-THIRD',
        'registration_number' => 'KS/KJ/26/0002',
        'email' => 'third@example.test',
    ])))->toThrow(QueryException::class);
});

it('does not issue sequence 10000', function () {
    DB::table('student_registration_sequences')->insert([
        'admission_section' => 'junior',
        'admission_year' => 2026,
        'last_sequence' => 9999,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect(fn () => app(StudentRegistrationNumber::class)->allocate('junior', 2026))
        ->toThrow(RegistrationSequenceExhausted::class);
});

it('keeps an issued registration identity immutable', function () {
    $record = StudentRecord::create([
        'student_reference' => 'KS/KJ/26/0001',
        'first_name' => 'Permanent',
        'last_name' => 'Identity',
        'registration_number' => 'KS/KJ/26/0001',
        'admission_section' => 'junior',
        'admission_year' => 2026,
        'registration_sequence' => 1,
        'parent_registered_phone' => '08012345678',
        'name' => 'Permanent Identity',
        'email' => 'permanent@example.test',
        'verified_at' => now(),
    ]);

    $record->registration_number = 'KS/KS/26/0001';

    expect(fn () => $record->save())->toThrow(LogicException::class);
    expect($record->fresh()->registration_number)->toBe('KS/KJ/26/0001');
});

it('allocates distinct numbers when two processes issue simultaneously', function () {
    $database = tempnam(sys_get_temp_dir(), 'keystone-registration-');
    if ($database === false) {
        throw new RuntimeException('Unable to create the concurrency-test database.');
    }

    try {
        $pdo = new PDO('sqlite:'.$database);
        $pdo->exec('PRAGMA journal_mode = WAL');
        $pdo->exec('PRAGMA busy_timeout = 10000');
        $pdo->exec('CREATE TABLE student_registration_sequences (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            admission_section VARCHAR(16) NOT NULL,
            admission_year INTEGER NOT NULL,
            last_sequence INTEGER NOT NULL DEFAULT 0,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            CONSTRAINT sequence_scope_unique UNIQUE (admission_section, admission_year)
        )');

        $results = Concurrency::driver('process')->run([
            concurrentRegistrationAllocationTask($database),
            concurrentRegistrationAllocationTask($database),
        ], timeout: 20);
        $numbers = collect($results)->pluck('registration_number')->sort()->values()->all();

        expect($numbers)->toBe(['KS/KJ/26/0001', 'KS/KJ/26/0002']);
    } finally {
        unset($pdo);
        @unlink($database);
        @unlink($database.'-shm');
        @unlink($database.'-wal');
    }
});
