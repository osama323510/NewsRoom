<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ArticlePublishedDbNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public string $message;
    public function __construct($message)
    {
        $this->message=$message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('the article in published')
            ->line('The introduction to the notification.')
            ->line('Thank you for using our application!');
    }


    public function toArray(object $notifiable): array
    {
        return [
            'message' => $this->message,
            'created_at' => now()->toDateTimeString(),
        ];
    }

}
