<?php

namespace App\Http\Middleware;

use App\Models\Company;
use App\Models\UserCompany;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckCompany
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (! $user) {
            abort(403, 'Unauthorized action.');
        }

       
        $companyParam = $request->route('company');

        if (is_object($companyParam)) {
            $companyId   = $companyParam->id;
            $companySlug = $companyParam->slug;
        } else {
            $companySlug = strtolower($companyParam);
            $companyId   = Company::where('slug', $companySlug)->value('id');
        }

        if (! $companyId) {
            abort(404, 'Company not found.');
        }

       
        if ($user->role === 'superadmin') {
            session([
                'company_id'   => $companyId,
                'company_slug' => $companySlug,
                'company_role' => 'superadmin',
            ]);

            return $next($request);
        }

      
        $userCompany = UserCompany::where('user_id', $user->id)
            ->where('company_id', $companyId)
            ->where('roles', 'admin')   
            ->first();

        if (! $userCompany) {
            abort(403, 'Unauthorized action.');
        }


        session([
            'company_id'   => $companyId,
            'company_slug' => $companySlug,
            'company_role' => 'admin',
        ]);

        return $next($request);
    }
}
