<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectPhoto extends Model
{
    protected $table = 'project_photo';
    public $timestamps = false;

    protected $fillable = ['project_id', 'image', 'post_date'];


        protected $appends = ['key_id'];

    public function getKeyIdAttribute()
    {
        return $this->getKey();
    }
}