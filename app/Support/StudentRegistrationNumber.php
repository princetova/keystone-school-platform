<?php

namespace App\Support;

use App\Exceptions\RegistrationSequenceExhausted;
use Illuminate\Support\Facades\DB;

final class StudentRegistrationNumber
{
    public const JUNIOR = 'junior';

    public const SENIOR = 'senior';

    /** @return array{registration_number: string, sequence: int} */
    public function allocate(string $admissionSection, int $admissionYear): array
    {
        $sectionCode = self::sectionCode($admissionSection);

        return DB::transaction(function () use ($admissionSection, $admissionYear, $sectionCode): array {
            $now = now();

            DB::table('student_registration_sequences')->insertOrIgnore([
                'admission_section' => $admissionSection,
                'admission_year' => $admissionYear,
                'last_sequence' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $updated = DB::table('student_registration_sequences')
                ->where('admission_section', $admissionSection)
                ->where('admission_year', $admissionYear)
                ->where('last_sequence', '<', 9999)
                ->increment('last_sequence', 1, ['updated_at' => $now]);

            if ($updated !== 1) {
                throw new RegistrationSequenceExhausted('The registration-number sequence for this section and admission year is exhausted.');
            }

            $sequence = (int) DB::table('student_registration_sequences')
                ->where('admission_section', $admissionSection)
                ->where('admission_year', $admissionYear)
                ->value('last_sequence');

            return [
                'registration_number' => sprintf('KS/%s/%02d/%04d', $sectionCode, $admissionYear % 100, $sequence),
                'sequence' => $sequence,
            ];
        }, attempts: 5);
    }

    public static function normalize(string $value): string
    {
        return mb_strtoupper(trim($value));
    }

    public static function isValid(string $value): bool
    {
        return preg_match('/\AKS\/K[JS]\/\d{2}\/\d{4}\z/', self::normalize($value)) === 1;
    }

    private static function sectionCode(string $admissionSection): string
    {
        return match ($admissionSection) {
            self::JUNIOR => 'KJ',
            self::SENIOR => 'KS',
            default => throw new \InvalidArgumentException('The admission section must be junior or senior.'),
        };
    }
}
