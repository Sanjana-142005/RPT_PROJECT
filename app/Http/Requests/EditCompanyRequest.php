<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EditCompanyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'group_name' => 'required|string',
            'company_name' => 'required|string',
            'corporate_id_number' => 'required|max:21|regex:/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]+$/',
            'is_listed' => 'required',
            'constitution_type' => 'required|string',
            'financial_year_end' => 'required|date',
            'status' => 'required|string',
            'consolidation_applicability' => 'required',
        ];
    }
}
