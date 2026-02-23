<?php

namespace App\Http\Requests;

use App\Constants\RoleConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\UserCompany;
use App\Models\Company;

class AddUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    private function allowedRoles(): array
    {
        return RoleConstant::roles();
    }

    public function rules(): array
    {
        $companyId = $this->route('company'); 
        $company = Company::where('slug', $companyId)->first();

        return [
            'name'   => ['required', 'string', 'max:255'],
            'mob_no' => ['required', 'digits:10', 'regex:/^[0-9]+$/'],
            'email'  => ['required', 'email', 'max:255'],

            'roles'   => ['required', 'array', 'min:1'],
            'roles.*' => [
                'required',
                Rule::in($this->allowedRoles()),
                function ($attribute, $value, $fail) use ($company) {
                    if (!$company) return;

                    $userExists = UserCompany::whereHas('user', function ($q) {
                        $q->where('email', $this->email);
                    })
                    ->where('company_id', $company->id)
                    ->where('roles', $value)
                    ->exists();

                    if ($userExists) {
                        $fail("The email '{$this->email}' already has the role '{$value}' in this company.");
                    }
                },
            ],

            //  department
            'department' => ['nullable', 'required_if:roles.*,proposer', 'string', 'max:255'],

            'status'     => ['required', 'in:0,1'],
        ];
    }

    public function messages(): array
    {
        return [
            'roles.*.in' =>
                'The selected role is invalid. Allowed roles: '
                . implode(', ', $this->allowedRoles()),

            'department.required_if' =>
                'Department is required when Proposer role is selected.',
        ];
    }
}
