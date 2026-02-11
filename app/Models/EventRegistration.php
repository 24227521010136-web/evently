<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventRegistration extends Model
{
    //
    protected $table = 'event_registrations';
    protected $fillable = [
        'student_id',
        'event_id',
        'status'
    ];
    public function student(){
        return $this->belongsTo(Student::class);
    }
    public function event(){
        return $this->belongsTo(Event::class);
    }
}
