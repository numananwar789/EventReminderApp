<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Event;
use App\Notifications\EventReminderNotification;

class DispatchEventReminders extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'reminders:dispatch';

    /**
     * The console command description.
     */
    protected $description = 'Dispatch event reminders to users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $events = Event::where('event_date', now()->format('Y-m-d H:i:00'))->get();

        foreach ($events as $event) {
            $event->user->notify(new EventReminderNotification($event));
        }

        $this->info('Event reminders dispatched successfully.');
    }
}
