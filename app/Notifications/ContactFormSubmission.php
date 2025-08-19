<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactFormSubmission extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $timeout = 60;

    public function __construct(
        public string $name,
        public string $email,
        public string $subject,
        public string $message
    ) {
        $this->onQueue('emails');
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Contact Form: ' . $this->subject)
            ->replyTo($this->email, $this->name)
            ->line('New contact form submission from your website:')
            ->line('**Name:** ' . $this->name)
            ->line('**Email:** ' . $this->email)
            ->line('**Subject:** ' . $this->subject)
            ->line('**Message:**')
            ->line($this->message)
            ->line('---')
            ->line('Sent from SavaClean Contact Form');
    }
}