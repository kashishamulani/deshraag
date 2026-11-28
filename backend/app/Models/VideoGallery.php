<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoGallery extends Model
{
    protected $table = 'video_gallery';
    protected $primaryKey = 'video_gallery_id'; // change if your column differs
    public $timestamps = false;

    protected $fillable = ['photo_title_id', 'video_gallery_title', 'video_gallery_link', 'post_date'];

    public function album()
    {
        return $this->belongsTo(PhotoTitle::class, 'photo_title_id', 'photo_title_id');
    }
}