<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ExportTemplate;
use App\Exports\UserExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\AddUserRequest;
use App\Imports\UserImport;
use App\Mail\UserPasswordMail;
use App\Models\Company;
use App\Models\User;
use App\Models\UserCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    /**
     * Display list of users
     */
    public function index(Request $request, $companySlug)
    {
        $authUser = Auth::user();

        if (Str::slug($authUser->company->company_name) !== $companySlug) {
            abort(404);
        }

        $company = $authUser->company;

        $usersQuery = User::where('company_id', $company->id)
            ->where(function ($q) {
                $q->whereNotIn('role', ['superadmin', 'admin'])
                    ->orWhereNull('role');
            });

        // Search by name, email, or roles
        if ($request->filled('search')) {
            $search = $request->search;
            $usersQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhereHas('UserCompanies', function ($q2) use ($search) {
                        $q2->where('roles', 'like', "%$search%");
                    });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $status = strtolower($request->status) === 'active' ? 1 : 0;
            $usersQuery->where('status', $status);
        }

        // Filter by role
        if ($request->filled('role')) {
            $role = $request->role;
            $usersQuery->whereHas('UserCompanies', function ($q) use ($role) {
                $q->where('roles', 'like', "%$role%");
            });
        }

        // Filter by dates
        if ($request->filled('start_date')) {
            $usersQuery->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $usersQuery->whereDate('created_at', '<=', $request->end_date);
        }

        // Sorting
        $allowedSorts = ['status', 'created_at', 'name'];
        $sortBy = in_array($request->get('sort_by'), $allowedSorts) ? $request->get('sort_by') : 'created_at';
        $sortDir = $request->get('sort_dir') === 'asc' ? 'asc' : 'desc';

        $perPage = $request->get('per_page', 5);

        $users = $usersQuery->with('UserCompanies')
            ->orderBy($sortBy, $sortDir)
            ->paginate($perPage)
            ->withQueryString();

        $companies = UserCompany::with('company')
            ->where('user_id', $authUser->id)
            ->get()
            ->groupBy('company_id')
            ->map(function ($items) {
                $company = $items->first()->company;

                return (object) [
                    'company_id' => $company->id,
                    'company_name' => $company->company_name,
                    'slug' => $company->slug,   // include slug
                    'roles' => $items->pluck('roles')->toArray(),
                ];
            })
            ->values();

        return view('users.index', compact('users', 'company', 'perPage', 'sortBy', 'sortDir', 'companies'));
    }

    /**
     * Show form to create a new user
     */
    public function create($company)
    {
        $availableRoles = ['l2_approver', 'proposer', 'l1_approver', 'management'];

        return view('users.add', [
            'title' => 'Add User',
            'company' => $company,
            'availableRoles' => $availableRoles,
        ]);
    }

    /**
     * Store a new user
     */
    public function store(AddUserRequest $request, $companySlug)
    {
        $authUser = Auth::user();

        $company = Company::where('slug', $companySlug)->firstOrFail();

        // Generate random password
        $randomPassword = Str::random(8);

        // Create user
        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($randomPassword);
        $user->mob_no = $request->mob_no;
        $user->department = $request->department;
        $user->status = $request->status;
        $user->created_by = $authUser->id;
        $user->company_id = $company->id;
        $user->role = $request->roles[0];
        $user->save();

        // Save all roles in user_companies table
        foreach ($request->roles as $role) {
            UserCompany::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'company_id' => $company->id,
                    'roles' => $role,
                ],
                [
                    'roles' => $role,
                ]
            );
        }

        // Send email with password
        Mail::to($user->email)->send(new UserPasswordMail($user, $randomPassword));

        return redirect()->route('users.index', ['company' => $company->slug])
            ->with('success', 'User created successfully!');
    }

    /**
     * Show form to edit user
     */
    public function edit($companySlug, $id)
    {
        $user = User::with('UserCompanies')->findOrFail($id);

        $company = Company::where('slug', $companySlug)->firstOrFail();

        $availableRoles = [
            'proposer',
            'l1_approver',
            'l2_approver',
            'management',
        ];

        $userCompanies = $user->UserCompanies()->where('company_id', $company->id)->get();
        $assignedRoles = [];

        foreach ($userCompanies as $uc) {
            $roles = $uc->roles;

            if (! is_array($roles)) {
                $decoded = json_decode($roles, true);
                $roles = $decoded ?: [$roles];
            }

            $assignedRoles = array_merge($assignedRoles, $roles);
        }

        $assignedRoles = array_unique($assignedRoles);

        return view('users.edit', ['title' => 'Edit User - '.$user->name], compact('user', 'company', 'availableRoles', 'assignedRoles'));
    }

    /**
     * Update an existing user
     */
    public function update(Request $request, $companySlug, $id)
    {
        $user = User::findOrFail($id);
        $company = Company::where('slug', $companySlug)->firstOrFail();

        DB::beginTransaction();

        try {
            $user->update([
                'name' => $request->name,
                'mob_no' => $request->mob_no,
                'email' => $request->email,
                'department' => in_array('proposer', $request->roles) ? $request->department : null,
                'status' => $request->status,
                'role' => $request->roles[0],
            ]);

            UserCompany::where('user_id', $user->id)
                ->where('company_id', $company->id)
                ->delete();

            foreach ($request->roles as $role) {
                UserCompany::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'company_id' => $company->id,
                        'roles' => $role,
                    ],
                    [
                        'roles' => $role,
                    ]
                );
            }

            DB::commit();

            return redirect()->route('users.index', ['company' => $companySlug])
                ->with('success', 'User updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to update user {$user->id}: ".$e->getMessage());

            return back()->withInput()->withErrors('Failed to update user. Please try again.');
        }
    }

    /**
     * Export users to Excel
     */
    public function export(Request $request, $companySlug)
    {
        $authUser = Auth::user();

        // Always use logged-in user's company
        $company = $authUser->company;

        $filters = [
            'search' => $request->search,
            'role' => $request->role,
            'status' => $request->status,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ];

        $fileName = 'users_'.now()->format('Ymd_His').'.xlsx';

        return Excel::download(
            new UserExport($company->id, $filters),
            $fileName
        );
    }

    /**
     * Export template
     */
    public function exportTemplate($companySlug)
    {
        $date = now()->format('Y-m-d');
        $fileName = "UserTemplate-{$date}.xlsx";

        return Excel::download(new ExportTemplate, $fileName);
    }

    /**
     * Handle Excel import
     */
    public function import(Request $request, $companySlug)
    {
        $company = Company::where('slug', $companySlug)->firstOrFail();

        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        try {
            $import = new UserImport($company->id);

            Excel::import($import, $request->file('file'));

            $importedCount = count($import->importedUsers);
            $skippedCount = count($import->skippedRows);

            if ($importedCount === 0 && $skippedCount > 0) {
                // No users imported, only skipped rows
                return response()->json([
                    'status' => 'error',
                    'message' => 'No users were imported. Please check your Excel file.',
                    'errors' => collect($import->skippedRows)->map(function ($row, $index) {
                        return [
                            'row' => $index + 1,
                            'attribute' => 'N/A',
                            'errors' => [$row['reason']],
                        ];
                    })->values(),
                ], 422);
            }

            return response()->json([
                'status' => 'success',
                'message' => "$importedCount user(s) imported successfully.",
                'imported_users' => collect($import->importedUsers)->pluck('email'),
                'skipped_rows' => $import->skippedRows,
            ]);

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $errors = collect($e->failures())->map(function ($failure) {
                return [
                    'row' => $failure->row(),
                    'attribute' => $failure->attribute(),
                    'errors' => $failure->errors(),
                ];
            })->values();

            $skipped = collect($import->skippedRows)->map(function ($row, $index) {
                return [
                    'row' => 'Skipped Row '.($index + 1),
                    'attribute' => 'N/A',
                    'errors' => [$row['reason']],
                ];
            });

            return response()->json([
                'status' => 'error',
                'message' => 'Some rows failed validation.',
                'errors' => $errors->merge($skipped)->values(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred during import: '.$e->getMessage(),
            ], 500);
        }
    }

    public function checkEmail(Request $request)
    {
        $email = $request->query('email');

        $user = User::where('email', $email)->first();

        if ($user) {
            return response()->json([
                'exists' => true,
                'name' => $user->name,
                'mob_no' => $user->mob_no,
            ]);
        }

        return response()->json(['exists' => false]);
    }
}