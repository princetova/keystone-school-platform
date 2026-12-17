<?php

namespace App\Services;

use App\Models\AdmissionEnquiry;

class AdmissionEnquiryWhatsApp
{
    public const TEMPLATE_BODY = "New Keystone admission enquiry {{1}}. Part {{2}}.\nDetails: {{3}}\nConfidential school notification. Please follow up with the parent or guardian.";

    /** @return list<string> */
    public function parts(AdmissionEnquiry $enquiry): array
    {
        $preference = match ($enquiry->boarding_preference) {
            'day' => 'Day', 'boarding' => 'Boarding', default => 'Not sure yet',
        };
        $details = implode(' | ', [
            'Received (Lagos): '.$enquiry->created_at->timezone('Africa/Lagos')->format('Y-m-d H:i:s'),
            'Parent/guardian: '.$enquiry->parent_name, 'Phone: '.$enquiry->phone,
            'Email: '.$enquiry->email, 'Intended grade: '.$enquiry->intended_grade,
            'Preference: '.$preference, 'Message: '.$enquiry->message,
        ]);
        $details = str_replace(["\r\n", "\r", "\n", "\t"], [' ↵ ', ' ↵ ', ' ↵ ', ' ⇥ '], $details);
        $parts = [];
        $part = '';
        $units = 0;
        foreach (mb_str_split($details, 1, 'UTF-8') as $character) {
            $size = intdiv(strlen(mb_convert_encoding($character, 'UTF-16LE', 'UTF-8')), 2);
            if ($units + $size > 800) {
                $parts[] = $part;
                $part = '';
                $units = 0;
            }
            $part .= $character;
            $units += $size;
        }
        $parts[] = $part;

        return $parts;
    }

    /** @return list<array{type: string, text: string}> */
    public function parameters(AdmissionEnquiry $enquiry, int $partIndex, int $partCount): array
    {
        $parts = $this->parts($enquiry);
        if ($partCount !== count($parts) || $partIndex < 1 || ! isset($parts[$partIndex - 1])) {
            throw new \RuntimeException('The enquiry message parts do not match their committed outbox.');
        }

        return [
            ['type' => 'text', 'text' => $enquiry->reference],
            ['type' => 'text', 'text' => $partIndex.'/'.$partCount],
            ['type' => 'text', 'text' => $parts[$partIndex - 1]],
        ];
    }
}
