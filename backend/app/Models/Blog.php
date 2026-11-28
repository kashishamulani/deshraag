<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $table = 'blogs';
    protected $primaryKey = 'blog_id'; // change if your column differs
    public $timestamps = false;

    protected $fillable = ['blog_title', 'blog_pic', 'blog_description', 'post_date'];

    public function images()
    {
        return $this->hasMany(BlogImage::class, 'blog_id', 'blog_id');
    }
}