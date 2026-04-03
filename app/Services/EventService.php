<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class EventService
{
    public function getAllEvents()
    {
        return Auth::user()->events()->ordered()->paginate(10);
    }

    public function createEvent(array $data)
    {
        return Auth::user()->events()->create($data);
    }
}
