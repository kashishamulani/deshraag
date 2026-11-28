<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminMaster extends Model
{
    protected $table = 'admin_master';
    protected $primaryKey = 'admin_id';
    public $timestamps = false; // table has no created_at/updated_at

    protected $fillable = ['admin_name', 'admin_pass', 'posted_date'];
    protected $hidden = ['admin_pass'];
}