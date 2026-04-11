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
   protected static function boot()
{
    parent::boot();

    static::creating(function ($registration) {
        $last = self::whereNotNull('reg_id')
                    ->orderBy('id', 'desc')
                    ->first();

        $nextNumber = ($last && $last->reg_id)
            ? ((int) substr($last->reg_id, -4)) + 1
            : 1;

        $registration->reg_id = 'EVT-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    });
}
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
    public  function hasAttended()
    {
        return $this->hasOne(Attendance::class, 'registration_id');
    }
    public  function certificate()
    {
        return $this->hasOne(Certificate::class, 'registration_id');
    }
}
