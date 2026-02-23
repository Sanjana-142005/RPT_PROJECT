<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\UserCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyRoleController extends Controller
{
    // Show company & role selection page
public function selectCompanyRole()
{
    $user = Auth::user();

    $companies = UserCompany::with('company')
        ->where('user_id', $user->id)
        ->get()
        ->groupBy('company_id') 
        ->map(function ($items) {
            $first = $items->first();
            return [
                'company_id'   => $first->company_id,
                'company_name' => $first->company->company_name ?? 'N/A',
                'roles'        => $items->pluck('roles')->flatten()->toArray(), // flatten nested arrays
            ];
        })
        ->values();

    // Always choose a default company (first one in the list)
    $defaultCompanyId = $companies->isNotEmpty() ? $companies[0]['company_id'] : null;

    return view('Auth.select-company-role', compact('user', 'companies', 'defaultCompanyId'));
}

    // Handle company & role selection
public function setCompanyRole(Request $request)
{
    $request->validate([
        'company_id' => 'required|integer|exists:companies,id',
        'role'       => 'required|string',
    ]);

    $user = Auth::user();

    // Verify the user has the selected role for this company
    $roles = UserCompany::where('user_id', $user->id)
        ->where('company_id', $request->company_id)
        ->pluck('roles')
        ->toArray();

    if (!in_array($request->role, $roles)) {
        return back()->with('error', 'You are not assigned to this role in this company.');
    }

    $company = Company::findOrFail($request->company_id);

    //  Update user table
    $user->update([
        'company_id' => $company->id,
        'role'       => $request->role,
    ]);

    //  Store in session (optional but useful)
    session([
        'company_slug' => $company->slug,
        'company_id'   => $company->id,
        'role'         => $request->role,
    ]);
    // Redirect to the correct dashboard
    return app(AuthController::class)->redirectByRole($request->role);
}
}
