<?php

namespace App\Notifications;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusUpdated extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Application $application)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $status = $this->application->status;

        $message = (new MailMessage)
            ->subject('Admission Application ' . $this->application->reference_no . ': ' . $status->label())
            ->greeting('Hello ' . $this->application->first_name . '!')
            ->line('The status of your application for ' . $this->application->program->name . ' is now: **' . $status->label() . '**.');

        if ($status === ApplicationStatus::Approved) {
            $message->line('Congratulations! Please wait for further instructions regarding enrollment.');
        }

        if ($this->application->remarks) {
            $message->line('Remarks: ' . $this->application->remarks);
        }

        return $message
            ->action('View My Application', route('applicant.dashboard'))
            ->line('Thank you for applying!');
    }
}