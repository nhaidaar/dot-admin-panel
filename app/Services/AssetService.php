<?php

namespace App\Services;

use App\Models\Asset;
use Illuminate\Database\QueryException;

class AssetService
{
    public function create(array $data): bool
    {
        return $this->write(fn () => (new Asset($data))->save());
    }

    public function update(Asset $asset, array $data): bool
    {
        return $this->write(fn () => $asset->update($data));
    }

    public function delete(Asset $asset): bool
    {
        return $this->write(fn () => $asset->delete());
    }

    private function write(callable $operation): bool
    {
        try {
            return $operation() === true;
        } catch (QueryException $e) {
            report($e);

            return false;
        }
    }
}
