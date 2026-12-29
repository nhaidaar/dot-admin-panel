<?php

namespace App\Http\Requests;

use App\Models\Asset;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssetRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', Rule::unique('assets')->ignore($this->route('asset'))],
            'name' => ['required', 'string', 'max:255'],
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'condition' => ['required', 'string', Rule::in(Asset::CONDITIONS)],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
