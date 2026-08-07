<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    public function group()
	{
		return $this->belongsTo( Group::class );
	}
	
	public function campaignmetas()
	{
		return $this->hasMany( CampaignMeta::class );
	}
}
