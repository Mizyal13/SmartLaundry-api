<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isAdmin() ?? false; }

    /**
     * Keterangan perubahan:
     * - Validasi create customer, phone opsional tapi minimal longgar.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:120',
            'phone' => 'nullable|string|min:8|max:30',
            'address' => 'nullable|string|max:255',
        ];
    }
}
