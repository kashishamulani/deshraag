<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $table = 'campaign';
    protected $primaryKey = 'campaign_id'; // change if your column differs
    public $timestamps = false;

    protected $fillable = [
        'category_id', 'title', 'short_desc', 'full_desc', 'main_image',
        'clocation', 'pre_amount', 'startdate', 'enddate',
        'goal', 'video_link', 'cstatus',
    ];

    public function images()
    {
        return $this->hasMany(CampaignImage::class, 'campaign_id', 'campaign_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }
}