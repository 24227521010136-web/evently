<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
    'user_id',
    'name',
    'email',
    'phone_number',
    'enrollment_number',
    'clg_name',
    'course',
    'password'
];
public function user(){
    return $this->belongsTo(User::class);
}
}
