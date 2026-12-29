<?php

namespace App\Models;

use App\Enums\AssetCondition;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['code', 'name', 'location_id', 'condition', 'notes'])]
class Asset extends Model
{
    protected function casts(): array
    {
        return [
            'condition' => AssetCondition::class,
        ];
    }

    #[Scope]
    protected function filter(Builder $query, array $filters): void
    {
        if (isset($filters['search'])) {
            $query->whereAny(['name', 'code'], 'like', '%'.$filters['search'].'%');
        }

        if (isset($filters['location_id'])) {
            $query->where('location_id', $filters['location_id']);
        }
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}
