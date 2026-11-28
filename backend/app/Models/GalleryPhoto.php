<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryPhoto extends Model
{
    protected $table = 'gallery_photo';
    protected $primaryKey = 'gallery_photo_id'; // change if your column differs
    public $timestamps = false;

    protected $fillable = ['photo_title_id', 'image', 'post_date'];
}