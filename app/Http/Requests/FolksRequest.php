<?php

namespace App\Http\Requests;

use App\Models\Folks;
use Illuminate\Support\Facades\Session;
use Illuminate\Foundation\Http\FormRequest;

class FolksRequest extends FormRequest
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
        return match ($this->method()) {
            'POST' => [
                // 'area_setting_id' => 'required',
                'name' => 'required',
                'type' => 'required',
                'gender' => 'required',
                'place_birth' => 'required',
                'date_birth' => 'required',
                'kk' => 'nullable',
                'nik' => 'nullable',
                'citizen_status' => 'required',
                'house_number' => 'required',
                'phone' => 'nullable',
                'whatsapp' => 'nullable|unique:folks,whatsapp',
                'classification' => 'required'
            ],
            'PUT', 'PATCH' => [
                // 'area_setting_id' => 'required',
                'name' => 'required',
                'type' => 'required',
                'gender' => 'required',
                'place_birth' => 'required',
                'date_birth' => 'required',
                'kk' => 'nullable',
                'nik' => 'nullable',
                'citizen_status' => 'required',
                'house_number' => 'required',
                'phone' => 'nullable',
                'whatsapp' => 'nullable|unique:folks,whatsapp,' . $this->id,
                'classification' => 'required'
            ],
            default => [],
        };
    }
}