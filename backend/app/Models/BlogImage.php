<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogImage extends Model
{
    protected $table = 'blog_images';
    protected $primaryKey = 'blog_image_id';
    public $timestamps = false;

    protected $fillable = ['blog_id', 'images'];

    protected $appends = ['key_id'];

    public function getKeyIdAttribute()
    {
        return $this->getKey();
    }
}