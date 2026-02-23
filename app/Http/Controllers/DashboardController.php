<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\UserCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function superadmin()
    {
        return view('superadmin.dashbaord');
    }

    public function superadmin_dashboard()
    {
        return view('superadmin.dashboard-overview');
    }

    public function admin(Company $company)
    {
        $user = Auth::user();
        $companies = $this->getUserCompanies($user);

        return view('Admin(User).dashboard', compact('company', 'user', 'companies'));
    }

    public function admin_dashboard(Company $company)
    {
        $user = Auth::user();
        $companies = $this->getUserCompanies($user);

        return view('Admin(User).dashboard_overview', compact('company', 'user', 'companies'));
    }

    public function management()
    {
        $user = Auth::user();
        $companies = $this->getUserCompanies($user);

        return view('management.dashboard', compact('user', 'companies'));
    }

    public function l1_approver()
    {
        $user = Auth::user();
        $companies = $this->getUserCompanies($user);

        return view('l1_approver.dashboard', compact('user', 'companies'));
    }

    public function l2_approver()
    {
        $user = Auth::user();
        $companies = $this->getUserCompanies($user);

        return view('l2_approver.dashboard', compact('user', 'companies'));
    }

    public function proposer()
    {
        $user = Auth::user();
        $companies = $this->getUserCompanies($user);

        return view('proposer.dashboard', compact('user', 'companies'));
    }

    /**
     * Store selected company + role
     */
    public function setContext(Request $request)
    {
        $request->validate([
            'company_id' => 'required|integer',
            'role'       => 'required|string',
        ]);

        $user = Auth::user();

        $roles = UserCompany::where('user_id', $user->id)
            ->where('company_id', $request->company_id)
            ->pluck('roles')
            ->toArray();

        if (! in_array($request->role, $roles)) {
            return back()->with('error', 'You are not assigned to this role.');
        }

        $company = Company::findOrFail($request->company_id);

        $user->update([
            'company_id' => $company->id,
            'role'       => $request->role,
        ]);

        session([
            'company_id'   => $company->id,
            'company_slug' => $company->slug,
            'role'         => $request->role,
        ]);

        return app(AuthController::class)->redirectByRole($request->role);
    }

    /**
     * Get all companies + roles of user
     */
    public function getUserCompanies($user)
    {
        return UserCompany::with('company')
            ->where('user_id', $user->id)
            ->get()
            ->groupBy('company_id')
            ->map(function ($items) {
                $company = $items->first()->company;

                return [
                    'company_id'   => $company->id,
                    'company_name' => $company->company_name,
                    'roles'        => $items->pluck('roles')->toArray(),
                ];
            })
            ->values()
            ->toArray();
    }

    /**
     * AJAX: get roles by company
     */
    public function getRoles($companyId)
    {
        $user = Auth::user();

        $roles = UserCompany::where('user_id', $user->id)
            ->where('company_id', $companyId)
            ->pluck('roles')
            ->toArray();

        return response()->json(['roles' => $roles]);
    }
}
