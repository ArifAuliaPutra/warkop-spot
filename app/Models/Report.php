<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['warkop_id', 'reporter_name', 'status', 'note'])]
class Report extends Model
{
    /**
     * Get the warkop that owns the report.
     */
    public function warkop(): BelongsTo
    {
        return $this->belongsTo(Warkop::class);
    }
}
