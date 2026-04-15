<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'category_id'      => ['required', 'integer', 'exists:categories,id'],
            'name'             => ['required', 'string', 'max:255'],
            'price'            => ['required', 'numeric', 'min:0'],
            
            // Variations
            'variations'       => ['nullable', 'array'],
            'variations.*.name' => ['required_with:variations', 'string', 'max:255'],
            'variations.*.price'=> ['required_with:variations', 'numeric', 'min:0'],
            
            // Add-ons
            'addons'           => ['nullable', 'array'],
            'addons.*.name'    => ['required_with:addons', 'string', 'max:255'],
            'addons.*.price'   => ['required_with:addons', 'numeric', 'min:0'],
        ];
    }
}
