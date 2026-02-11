<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    //
    
    protected $fillable =[
        'name',
        'department_id',
        'designation',
        'phone_number',
        'email',
        'password',
        'profile_image',
        'is_active'
    ];
    public function department(){
        return $this->belongsTo(Department::class);
    }
}
