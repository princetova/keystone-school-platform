<?php

namespace App\Services;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdmissionEnquiryFormToken
{
    public function issue(string $owner): string
    {
        return Crypt::encryptString(json_encode(['nonce' => (string) Str::uuid(), 'owner' => $owner, 'issued' => now()->getTimestamp()], JSON_THROW_ON_ERROR));
    }

    public function verify(string $token, string $owner): string
    {
        try {
            $data = json_decode(Crypt::decryptString($token), true, flags: JSON_THROW_ON_ERROR);
        } catch (DecryptException|\JsonException) {
            $data = null;
        }
        if (! is_array($data) || ! is_string($data['owner'] ?? null) || ! hash_equals($owner, $data['owner'])
            || ! is_string($data['nonce'] ?? null) || ! Str::isUuid($data['nonce']) || ! is_int($data['issued'] ?? null)) {
            throw ValidationException::withMessages(['submission_token' => 'Please reload the enquiry form and try again.']);
        }
        $age = now()->getTimestamp() - $data['issued'];
        if ($age < (int) config('admissions.minimum_form_seconds') || $age > (int) config('admissions.form_lifetime_seconds')) {
            throw ValidationException::withMessages(['submission_token' => $age < 0 || $age > 7200
                ? 'This form has expired. Please reload it.' : 'Please take a moment to review your details, then submit again.']);
        }

        return $data['nonce'];
    }
}
