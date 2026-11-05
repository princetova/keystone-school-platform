<?php

namespace App\Notifications;

use App\Models\StudentRecord;
use Carbon\CarbonInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentActivationInvitation extends Notification
{
    use Queueable;

    public function __construct(
        public readonly StudentRecord $studentRecord,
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
            ->subject('Activate your Keystone student account')
            ->greeting('Hello '.$this->studentRecord->name.',')
            ->line('Keystone British Schools has prepared a student account for your verified school record.')
            ->action('Activate student account', route('student.activation.show', ['token' => $this->token]))
            ->line('This private link expires '.$this->expiresAt->diffForHumans().'. It works once and must not be shared.')
            ->line('If you were not expecting this invitation, contact the school through an official channel.');
    }
}
