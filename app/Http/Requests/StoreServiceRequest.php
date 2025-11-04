<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isAdmin() ?? false; }

    /**
     * Keterangan perubahan:
     * - Validasi create service, name unik, unit valid, base_price >=0
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100|unique:services,name',
            'unit' => 'required|in:kg,item',
            'base_price' => 'required|integer|min:0',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
