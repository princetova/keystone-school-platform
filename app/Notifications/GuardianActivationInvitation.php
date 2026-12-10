<?php

namespace App\Notifications;

use App\Models\GuardianRecord;
use Carbon\CarbonInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GuardianActivationInvitation extends Notification
{
    use Queueable;

    public function __construct(
        public readonly GuardianRecord $guardianRecord,
        public readonly string $token,
        public readonly CarbonInterface $expiresAt,
    ) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Activate your Keystone parent account')
            ->greeting('Hello '.$this->guardianRecord->first_name.',')
            ->line('Keystone British Schools has prepared a parent account for your school-verified guardian record.')
            ->action('Activate parent account', route('parent.activation.show', ['token' => $this->token]))
            ->line('This private link expires '.$this->expiresAt->diffForHumans().'. It works once and must not be shared.')
            ->line('Your child’s registration number and registered phone help confirm the approved record, but they cannot grant access without this invitation.')
            ->line('If you were not expecting this invitation, contact the school through an official channel.');
    }
}
