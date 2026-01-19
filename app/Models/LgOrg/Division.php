<?php

namespace App\Models\LgOrg;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $with = ['departments'];

	/**
	 * The attributes that aren't mass assignable.
	 *
	 * @var array<string>|bool
	 */
	protected $guarded = [];

    public function departments(){
        return $this->hasMany(Department::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'active' => 'decimal:2',
        ];
    }
}
