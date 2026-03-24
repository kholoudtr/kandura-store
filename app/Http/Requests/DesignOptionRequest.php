<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DesignOptionRequest extends FormRequest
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
            'name_ar' => 'required|string|max:100',
            'name_en' => 'required|string|max:100',
            'type' => 'required|in:color,fabric,dome,sleeve',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'nullable|boolean'
        ];
    }
}
