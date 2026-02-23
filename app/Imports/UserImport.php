<?php

namespace App\Imports;

use App\Mail\UserPasswordMail;
use App\Models\User;
use App\Models\UserCompany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Validators\Failure;

class UserImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    protected $companyId;

    protected $allowedRoles = ['proposer', 'l1_approver', 'l2_approver', 'management'];

    public $importedUsers = [];
    public $skippedRows = [];

    public function __construct($companyId)
    {
        $this->companyId = $companyId;
    }

    public function model(array $row)
    {
        try {
            $authUser = Auth::user();

            // Normalize Excel headers and trim values
            $row = array_change_key_case($row, CASE_LOWER);
            $row = array_map(fn($v) => trim($v), $row);

            $name = $row['name'] ?? null;
            $email = $row['email'] ?? null;
            $mobileNo = $row['mobile_no'] ?? null;
            $department = $row['department'] ?? null;
            $statusText = strtolower($row['status'] ?? 'active');
            $status = ($statusText === 'inactive' || $statusText === '0') ? 0 : 1;

            // Process roles (comma separated)
            $roles = [];
            if (!empty($row['roles'])) {
                $roles = array_map(fn($r) => strtolower(trim($r)), explode(',', $row['roles']));
                $roles = array_filter($roles, fn($r) => in_array($r, $this->allowedRoles));
            }

            if (empty($roles)) {
                $this->skippedRows[] = [
                    'row' => $row,
                    'reason' => 'No valid roles provided'
                ];
                Log::warning("Skipped user {$email} – no valid roles provided.");
                return null;
            }

            // Generate random password
            $randomPassword = Str::random(8);

            // Create user
            $user = User::create([
                'name'       => $name,
                'email'      => $email,
                'password'   => bcrypt($randomPassword),
                'mob_no'     => $mobileNo,
                'department' => $department,
                'status'     => $status,
                'created_by' => $authUser->id ?? null,
                'company_id' => $this->companyId,
                'role'       => $roles[0], 
            ]);

            // Save roles in UserCompany  table
            foreach ($roles as $role) {
                UserCompany::updateOrCreate(
                    [
                        'user_id'    => $user->id,
                        'company_id' => $this->companyId,
                        'roles'      => $role
                    ],
                    [
                        'roles' => $role
                    ]
                );
            }

            $this->importedUsers[] = $user;

            // Send password email 
            Mail::to($user->email)->queue(new UserPasswordMail($user, $randomPassword));

            return $user;

        } catch (\Exception $e) {
            $this->skippedRows[] = [
                'row'    => $row,
                'reason' => 'Exception: ' . $e->getMessage()
            ];
            Log::error("Failed to import user {$row['email']}: " . $e->getMessage());
            return null;
        }
    }

    public function rules(): array
    {
        return [
            'name'      => 'required|string',
            'email'     => 'required|email|unique:users,email',
            'mobile_no' => ['required', 'min:10'], 
            'roles'     => ['required', 'string', function ($attribute, $value, $fail) {
                $roles = array_map(fn($r) => strtolower(trim($r)), explode(',', $value));
                foreach ($roles as $role) {
                    if (!in_array($role, $this->allowedRoles)) {
                        $fail("Invalid role: $role. Allowed roles: " . implode(', ', $this->allowedRoles));
                    }
                }
            }],
            'status'    => ['required', function($attribute, $value, $fail) {
                $valueLower = strtolower(trim($value));
                if (!in_array($valueLower, ['active', 'inactive', '0', '1'])) {
                    $fail('Invalid status: ' . $value);
                }
            }],
        ];
    }

    public function customValidationMessages()
    {
        return [
            'name.required'      => 'The name field is required.',
            'email.required'     => 'The email field is required.',
            'email.unique'       => 'This email is already registered.',
            'roles.required'     => 'At least one valid role is required.',
            'status.required'    => 'Status is required.',
            'mobile_no.required' => 'Mobile number is required.',
            'mobile_no.regex'    => 'Mobile number must be 10-15 digits.',
        ];
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            $this->skippedRows[] = [
                'row'    => $failure->row(),
                'reason' => implode(', ', $failure->errors())
            ];
            Log::warning("Skipped row {$failure->row()}: " . implode(', ', $failure->errors()));
        }
    }
}
