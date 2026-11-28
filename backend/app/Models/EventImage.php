<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventImage extends Model
{
    protected $table = 'event_images';
    protected $primaryKey = 'event_image_id';
    public $timestamps = false;

    protected $fillable = ['event_id', 'images'];

    protected $appends = ['key_id'];

    public function getKeyIdAttribute()
    {
        return $this->getKey();
    }
}