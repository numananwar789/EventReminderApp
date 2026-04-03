<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EventReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public $event)
    {
        //
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $url = route('events.show', $this->event->id);

        return (new MailMessage)
            ->subject('Reminder: ' . $this->event->title)
            ->line('Your event is happening now!')
            ->line('Title: ' . $this->event->title)
            ->line('Time: ' . $this->event->event_date->format('D, d M Y h:i A'))
            ->action('View Event', $url)
            ->line('Thank you!');
    }
}
