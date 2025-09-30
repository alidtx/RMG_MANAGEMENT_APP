<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFabricRequest extends FormRequest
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
            'supplier_id' => 'required|exists:suppliers,id',
            'fabric_no' => 'required|string',
            'composition' => 'required|string',
            'gsm' => 'required|integer',
            'qty' => 'required|numeric',
            'cuttable_width' => 'required|numeric',
            'production_type' => 'required|in:Sample Yardage,SMS,Bulk',
            'construction' => 'nullable|string',
            'color_pantone_code' => 'nullable|string',
            'weave_type' => 'nullable|string',
            'finish_type' => 'nullable|string',
            'dyeing_method' => 'nullable|string',
            'printing_method' => 'nullable|string',
            'lead_time' => 'nullable|integer',
            'moq' => 'nullable|numeric',
            'shrinkage' => 'nullable|numeric',
            'remarks' => 'nullable|string',
            'fabric_selected_by' => 'nullable|string',
            'image' => 'nullable|image',
        ];
    }
}