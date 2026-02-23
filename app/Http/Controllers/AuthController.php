<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\UserCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('Auth.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::attempt($request->only('email', 'password'))) {
            return back()->with('error', 'Invalid email or password');
        }

        $request->session()->regenerate();
        $user = Auth::user();

        // Superadmin direct dashboard
        if ($user->role === 'superadmin') {
            return redirect()->route('superadmin.dashboard_overview');
        }

        // Get user companies and roles
        $companies = UserCompany::with('company')
            ->where('user_id', $user->id)
            ->get()
            ->groupBy('company_id') 
            ->map(function ($items) {
                $first = $items->first();
                return [
                    'company_id' => $first->company_id,
                    'company_name' => $first->company->company_name ?? 'N/A',
                    'roles' => $items->pluck('roles')->toArray(), 
                ];
            })
            ->values();

        if ($companies->isEmpty()) {
            Auth::logout();
            return back()->with('error', 'You are not assigned to any company.');
        }

        if ($companies->count() === 1 && count($companies[0]['roles']) === 1) {
            session([
                'company_id' => $companies[0]['company_id'],
                'role' => $companies[0]['roles'][0],
            ]);

            return $this->redirectByRole($companies[0]['roles'][0]);
        }

        session(['companies_roles' => $companies]);

        return redirect()->route('select.company.role');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Redirect by role
public function redirectByRole($role)
{
    

    $companySlug = session('company_slug');

    if (!$companySlug) {
        return redirect()->route('login')->withErrors('Company not found in session.');
    }

Log::info('Role: ' . $role);
Log::info('Company Slug: ' . $companySlug);

    return match (trim($role)) {
        'admin'       => redirect()->route('admin.dashboard_overview', ['company' => $companySlug]),
        'proposer'    => redirect()->route('proposer.dashboard', ['company' => $companySlug]),
        'management'  => redirect()->route('management.dashboard', ['company' => $companySlug]),
        'l1_approver' => redirect()->route('l1_approver.dashboard', ['company' => $companySlug]),
        'l2_approver' => redirect()->route('l2_approver.dashboard', ['company' => $companySlug]),
        default       => redirect()->route('login'),

    };

  
}

}
