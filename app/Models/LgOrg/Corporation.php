<?php

namespace App\Models\LgOrg;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Corporation extends Model
{
    use HasUuids;

    protected $primaryKey = "uuid";

    public function departments(): BelongsToMany
    {
        return $this->belongsToMany(Department::class
            ,'corporation_department'
        );
    }
}
