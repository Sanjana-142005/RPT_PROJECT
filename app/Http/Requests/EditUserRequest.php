<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EditUserRequest extends FormRequest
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
            'name' => ['required'],
            'mob_no' => ['required', 'digits:10', 'regex:/^[0-9]+$/'],
            'email' => ['required', 'email'],

            //  CORRECT multi-role validation
            'roles' => ['required'],
            // 'roles.*' => ['required', Rule::in($this->allowedRoles())],

            'department' => ['nullable', 'required_if:roles.*,proposer'],
            'status' => ['required', 'in:0,1'],
        ];
    }

    // public function messages(): array
    // {
    //     return [
    //         'roles.*.in' => 'The selected role is invalid. Allowed roles: '
    //             .implode(', ', $this->allowedRoles()),
    //     ];
    // }
}
