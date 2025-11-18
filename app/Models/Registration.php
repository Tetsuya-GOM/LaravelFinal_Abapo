<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    /** @use HasFactory<\Database\Factories\RegistrationFactory> */
    use HasFactory;

    protected $fillable = [
        'event_id',
        'attendee_name',
        'attendee_email',
        'year_level',
        'notes',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
