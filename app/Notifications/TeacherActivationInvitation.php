<?php

namespace App\Notifications;

use App\Models\TeacherRecord;
use Carbon\CarbonInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TeacherActivationInvitation extends Notification
{
    use Queueable;

    public function __construct(
        public readonly TeacherRecord $teacherRecord,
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
            ->subject('Activate your Keystone teacher account')
            ->greeting('Hello '.$this->teacherRecord->first_name.',')
            ->line('Keystone British Schools has prepared a teacher account for your school-authorized staff record.')
            ->action('Activate teacher account', route('teacher.activation.show', ['token' => $this->token]))
            ->line('This private link expires '.$this->expiresAt->diffForHumans().'. It works once and must not be shared.')
            ->line('If you were not expecting this invitation, contact the school through an official channel.');
    }
}
