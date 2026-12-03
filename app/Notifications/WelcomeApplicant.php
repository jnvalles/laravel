<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class WelcomeApplicant extends Notification implements ShouldQueue
{
    use Queueable;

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
        return (new MailMessage)
            ->subject('Welcome to the Admission System')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your applicant account has been created.')
            ->line('To complete your application:')
            ->line('Step 1 - Fill in the application form')
            ->line('Step 2 - Upload the required documents')
            ->line('Step 3 - Submit your application for review')
            ->action('Go to My Dashboard', route('applicant.dashboard'))
            ->line('Thank you for applying!');
    }
}
