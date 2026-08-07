<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    /**
	 * A group has many numbers because they are uploaded by him
	 *
	 * @return \Illuminate\Database\Eloquent\Relations\HasMany
	 */
	public function contacts()
	{
        return $this->hasMany( Contact::class );
	}
	
	public function campaigns()
	{
        return $this->hasMany( Campaign::class );
    }
}
