<?php

namespace App\Http\Requests;

use App\Models\Mod;
use Illuminate\Foundation\Http\FormRequest;

class StoreModRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Mod::class);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
        ];
    }
}
