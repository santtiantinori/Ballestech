<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación.
     */
    public function rules(): array
    {
        return [
            'category_id'     => ['required', 'exists:categories,id'],
            'additional_categories' => ['sometimes', 'array'],
            'additional_categories.*' => ['integer', 'distinct', 'exists:categories,id'],
            'brand_id'        => ['required', 'exists:brands,id'],
            'model'           => ['nullable', 'max:150'],
            'capacity'        => ['nullable', 'max:100'],
            'color'           => ['nullable', 'max:100'],
            'imei'            => ['nullable', 'max:50'],
            'purchase_price'  => ['required', 'numeric', 'min:0'],
            'sale_price'      => ['required', 'numeric', 'min:0'],
            'stock'           => ['required', 'integer', 'min:0'],
            'description'     => ['nullable'],
            'image'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096',],                                                   
            ];
    }

    /**
     * Mensajes personalizados.
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Debe seleccionar una categoría.',
            'brand_id.required'    => 'Debe seleccionar una marca.',
            'purchase_price.required' => 'Debe ingresar el precio de compra.',
            'sale_price.required'  => 'Debe ingresar el precio de venta.',
            'stock.required'       => 'Debe ingresar el stock.',
        ];
    }
}