<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCltLayupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required', 
                'string', 
                'max:255',
                \Illuminate\Validation\Rule::unique('clt_layups')->where(function ($query) {
                    $supplier = $this->route('supplier');
                    $supplierId = $supplier instanceof \App\Models\Supplier ? $supplier->id : $supplier;
                    return $query->where('supplier_id', $supplierId);
                })
            ],
        ];
    }
}
