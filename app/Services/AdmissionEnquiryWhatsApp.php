<?php

namespace App\Services;

use App\Models\AdmissionEnquiry;

class AdmissionEnquiryWhatsApp
{
    public function clickToChatMessage(AdmissionEnquiry $enquiry): string
    {
        $preference = match ($enquiry->boarding_preference) {
            'day' => 'Day', 'boarding' => 'Boarding', default => 'Not sure yet',
        };

        return implode("\n", [
            'KEYSTONE BRITISH SCHOOLS', 'ADMISSION ENQUIRY', '',
            'Reference: '.$enquiry->reference,
            'Received (Lagos): '.$enquiry->created_at->timezone('Africa/Lagos')->format('Y-m-d H:i:s'), '',
            'Parent/guardian: '.$enquiry->parent_name, 'Phone: '.$enquiry->phone,
            'Email: '.$enquiry->email, 'Intended grade: '.$enquiry->intended_grade,
            'Preference: '.$preference, '', 'Message:', $enquiry->message,
        ]);
    }

    public function clickToChatUrl(AdmissionEnquiry $enquiry, string $line): string
    {
        $numbers = ['1' => '2348032200728', '2' => '2347072055517'];
        abort_unless(isset($numbers[$line]), 404);

        $message = $this->clickToChatMessage($enquiry);
        // The public wa.me redirect normalized supplementary Unicode to U+FFFD
        // in verification. Its public share page preserves the original text.
        if (preg_match('/[\x{10000}-\x{10FFFF}]/u', $message) === 1) {
            return 'https://api.whatsapp.com/send?phone='.$numbers[$line].'&text='.rawurlencode($message);
        }

        return 'https://wa.me/'.$numbers[$line].'?text='.rawurlencode($message);
    }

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
