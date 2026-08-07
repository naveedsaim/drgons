<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    public function contact()
	{
		return $this->belongsTo( Contact::class );
	}
}
