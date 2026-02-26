<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCltLayerRequest extends FormRequest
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
            'layer_order' => [
                'required', 
                'integer', 
                'min:1',
                \Illuminate\Validation\Rule::unique('clt_layers')->where(function ($query) {
                    $layup = $this->route('layup');
                    $layupId = $layup instanceof \App\Models\CltLayup ? $layup->id : $layup;
                    return $query->where('layup_id', $layupId);
                })
            ],
            'thickness' => ['required', 'numeric', 'min:0'],
            'width' => ['required', 'numeric', 'min:0'],
            'angle' => ['required', 'numeric'],
        ];
    }
}
