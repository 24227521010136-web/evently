<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable=[
        'title',
        'slug',
        'description',
        'created_by',
        'start_datetime',
        'end_datetime',
        'event_category_id',
        'organizer_type',
        'organizer_id',
        'meeting_link',
        'max_participants',
        'registration_deadline',
        'banner_image',
        'venue',
        'mode',
        'visibility',
        'is_featured',
        'status',
    ];

 public function admin()
    {
        return $this->belongsTo(Admin::class, 'organizer_id');
    }
    public function category()
    {
        return $this->belongsTo(EventCategory::class, 'event_category_id');
    }
    protected $appends = ['banner_image_url'];

public function getBannerImageUrlAttribute()
{
    return $this->banner_image
        ? asset('storage/' . $this->banner_image)
        : null;
}

}
