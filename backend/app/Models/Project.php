<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'projects';
    protected $primaryKey = 'project_id'; // change if your column differs
    public $timestamps = false;

    protected $fillable = [
        'p_type', 'project_name', 'project_desc',
        'project_year', 'project_time', 'posted_date',
        'project_cover'
    ];

        public function photos()
    {
        return $this->hasMany(ProjectPhoto::class, 'project_id', 'project_id');
    }
}