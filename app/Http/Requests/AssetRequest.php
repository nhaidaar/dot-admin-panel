<?php

namespace App\Http\Requests;

use App\Enums\AssetCondition;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssetRequest extends FormRequest
{
    public function rules(): array
    {
        if ($this->routeIs('assets.index')) {
            $this->redirectRoute = 'assets.index';

            return $this->filterRules();
        }

        return $this->saveRules();
    }

    private function filterRules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
        ];
    }

    private function saveRules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', Rule::unique('assets')->ignore($this->route('asset'))],
            'name' => ['required', 'string', 'max:255'],
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'condition' => ['required', 'string', Rule::enum(AssetCondition::class)],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
