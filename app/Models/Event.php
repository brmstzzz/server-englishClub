<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['title', 'description', 'date'];

    public function participants()
    {
        return $this->hasMany(Participant::class);
    }
}