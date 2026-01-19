<?php

namespace App\Models\LgOrg;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Department extends Model
{
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function corporations(): BelongsToMany
    {
        return $this->belongsToMany(Corporation::class);
    }
}
