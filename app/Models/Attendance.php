<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    //
    protected $fillable =[
        'registration_id',
        'event_id',
        'scanned_at'
    ];

     public function eventRegistration()
    {
        return $this->belongsTo(EventRegistration::class, 'registration_id');
    }
     public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
