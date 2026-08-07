<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
	protected $fillable = ['user_id', 'first_name', 'last_name', 'email', 'phone_number', 'group_id', 'country_code'];
    
	/**
	 * A contact has many schedule because they are uploaded by him
	 *
	 * @return \Illuminate\Database\Eloquent\Relations\HasMany
	 */
	public function schedules()
	{
        return $this->hasMany( Schedule::class );
    }

	/**
	 * A contact has many schedule because they are uploaded by him
	 *
	 * @return \Illuminate\Database\Eloquent\Relations\HasMany
	 */
	public function faxes()
	{
        return $this->hasMany( Fax::class );
    }
	public function logs()
	{
        return $this->hasMany( Log::class );
	}
	/**
	 * One number must be belonged to a group
	 *
	 * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
	 */
	public function group()
	{
		return $this->belongsTo( Group::class );
	}
}
