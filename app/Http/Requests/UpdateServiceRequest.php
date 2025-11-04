<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isAdmin() ?? false; }

    /**
     * Keterangan perubahan:
     * - Validasi update service, name unik kecuali dirinya.
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required','string','max:100',
                Rule::unique('services','name')->ignore($this->route('id')),
            ],
            'unit' => 'required|in:kg,item',
            'base_price' => 'required|integer|min:0',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
