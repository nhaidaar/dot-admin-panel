<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class Location extends Model
{
    public static function options(): Collection
    {
        return self::orderBy('name')->get(['id', 'name']);
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }
}
