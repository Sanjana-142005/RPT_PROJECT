<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required', 'string',
            'email' => 'required', 'string', 'max:255', 'unique:users,email',
            'mob_no' => 'required', 'digits:10', 'regex:/^[0-9]+$/',
            'company_id' => 'required', 'integer', 'exists:companies,id',
            'status' => 'required', 'in:0,1',
        ];
    }
}
