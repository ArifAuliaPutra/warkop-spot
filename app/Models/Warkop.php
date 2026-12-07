<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['name', 'area', 'address', 'outlet_estimate', 'open_hours', 'current_status'])]
class Warkop extends Model
{
    /**
     * Get the facilities that belong to the warkop.
     */
    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class, 'warkop_facility')->withTimestamps();
    }

    /**
     * Get the latest report for the warkop.
     */
    public function latestReport(): HasOne
    {
        return $this->hasOne(Report::class)->latestOfMany('created_at');
    }

    /**
     * Get the reports for the warkop.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class)->latest();
    }
}
