<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    //
        protected $table = 'certificates';

    protected $fillable = [
        'registration_id',
        'student_id',
        'event_id',
        'issued_at'
    ];

    public function registration()
{
    return $this->belongsTo(EventRegistration::class, 'registration_id');
}
}
