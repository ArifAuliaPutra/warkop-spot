<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name'])]
class Facility extends Model
{
    /**
     * Get the warkops that belong to the facility.
     */
    public function warkops(): BelongsToMany
    {
        return $this->belongsToMany(Warkop::class, 'warkop_facility')->withTimestamps();
    }
}
