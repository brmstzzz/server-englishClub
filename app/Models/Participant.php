<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'jenis_kelamin', 'event_id', 'schedule_id'];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}