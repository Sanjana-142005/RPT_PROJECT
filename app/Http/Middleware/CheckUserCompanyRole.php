<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\UserCompany;
use App\Models\Company;

class CheckUserCompanyRole
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Superadmin bypass
        if ($user->role === 'superadmin') {
            return $next($request);
        }

        // Check session keys
        if (! $request->session()->has('company_slug') || ! $request->session()->has('role')) {
            return redirect()->route('select.company.role')
                ->with('error', 'Please select your company and role first.');
        }

        $companySlug = $request->session()->get('company_slug');
        $role = $request->session()->get('role');

        // Get company ID
        $companyId = Company::where('slug', $companySlug)->value('id');

        if (! $companyId) {
            return redirect()->route('select.company.role')
                ->with('error', 'Selected company not found.');
        }

        // Get all user-company roles
        $userCompanies = UserCompany::where('user_id', $user->id)
            ->where('company_id', $companyId)
            ->get();

        if ($userCompanies->isEmpty()) {
            return redirect()->route('select.company.role')
                ->with('error', 'You are not assigned to this company.');
        }

        // Check if the requested role exists in any of the rows
        $hasRole = $userCompanies->contains(function($uc) use ($role) {
            $roles = is_array($uc->roles) ? $uc->roles : json_decode($uc->roles, true);
            $roles = is_array($roles) ? array_map('trim', $roles) : [$uc->roles]; 

            return in_array($role, $roles);
        });

        if (! $hasRole) {
            return redirect()->route('select.company.role')
                ->with('error', 'You are not assigned to this role.');
        }

        return $next($request);
    }
}
