<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'test@example.com')->first();

        if ($user) {
            Event::create([
                'user_id' => $user->id,
                'title' => 'Project Deadline',
                'description' => 'Final submission for the Project.',
                'event_date' => Carbon::now()->addDays(1),
            ]);

            Event::create([
                'user_id' => $user->id,
                'title' => 'Initial Planning',
                'description' => 'Past event to test status indicators.',
                'event_date' => Carbon::now()->subDays(2),
            ]);
        }
    }
}
