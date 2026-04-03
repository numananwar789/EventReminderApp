<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['title', 'description', 'event_date', 'user_id'];
    protected $casts = ['event_date' => 'datetime'];

    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>', now());
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('event_date', 'asc');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
