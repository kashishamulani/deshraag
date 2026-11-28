<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignImage extends Model
{
    protected $table = 'campaign_images';
    protected $primaryKey = 'campaign_image_id'; // change if your column differs
    public $timestamps = false;

    protected $fillable = ['campaign_id', 'images'];

    protected $appends = ['key_id'];

    public function getKeyIdAttribute()
    {
        return $this->getKey();
    }
}