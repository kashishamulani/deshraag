<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    protected $table = 'vacancy';
    protected $primaryKey = 'vacancy_id'; // change if your column differs
    public $timestamps = false;

    protected $fillable = [
        'vacancy_name', 'vacancy_location', 'vacancy_education',
        'vacancy_expirence', // spelling matches your existing column
        'vacancy_skills', 'vacancy_profile', 'vacancy_to',
        'vacancy_status', 'post_date',
    ];
}