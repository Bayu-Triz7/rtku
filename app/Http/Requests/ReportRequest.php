<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReportRequest extends FormRequest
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
            // 'area_setting_id' => 'required',
            // 'folk_id' => 'required',
            'report_category_id' => 'required',
            'name' => 'nullable',
            'report' => 'required',
            'image' => 'nullable|image',
        ];
    }
}
