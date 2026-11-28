<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'event';
    protected $primaryKey = 'event_id'; // change if your column differs
    public $timestamps = false;

    protected $fillable = [
        'event_date', 'event_pic', 'event_title',
        'event_location', 'event_desc', 'post_date',
    ];

    public function images()
    {
        return $this->hasMany(EventImage::class, 'event_id', 'event_id');
    }
}