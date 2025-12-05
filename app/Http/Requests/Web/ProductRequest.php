<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Product Request - Web
 *
 * SOLID: Single Responsibility Principle (SRP)
 * This class is responsible only for validating product form data for web interface.
 */
class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only admins can manage products
        return $this->user() && $this->user()->isAdmin();
    }

    /**
     * Prepare the data for validation.
     * Handle checkbox: when unchecked, it doesn't send any value.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->has('is_active') ? true : false,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];

        // For updates, make fields optional
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['name'] = ['sometimes', 'required', 'string', 'max:255'];
            $rules['price'] = ['sometimes', 'required', 'numeric', 'min:0'];
            $rules['stock'] = ['sometimes', 'required', 'integer', 'min:0'];
        }

        return $rules;
    }
}

