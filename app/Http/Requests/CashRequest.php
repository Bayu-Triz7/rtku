<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CashRequest extends FormRequest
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
            'area_setting_id' => 'required',
            // 'bill_type_id' => 'nullable',
            'created_by' => 'required',
            // 'model_name' => 'nullable',
            // 'model_id' => 'nullable',
            'type' => 'required',
            'value' => 'required',
            'description' => 'required',
            'type_cash' => 'required'
        ];
    }
}