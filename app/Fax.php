<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Fax extends Model
{
    /**
	 * One contact must be belonged to a schedule
	 *
	 * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
	 */
	public function contact()
	{
		return $this->belongsTo( Contact::class );
	}
}
