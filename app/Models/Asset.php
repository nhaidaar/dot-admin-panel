<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['code', 'name', 'location_id', 'condition', 'notes'])]
class Asset extends Model
{
    public const CONDITIONS = ['Baik', 'Rusak Ringan', 'Rusak Berat'];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}
