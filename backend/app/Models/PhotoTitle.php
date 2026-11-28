<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoTitle extends Model
{
    protected $table = 'photo_title';
    protected $primaryKey = 'photo_title_id';
    public $timestamps = false;

    protected $fillable = ['photo_title', 'image', 'post_date'];

    public function photos()
    {
        return $this->hasMany(GalleryPhoto::class, 'photo_title_id', 'photo_title_id');
    }
}