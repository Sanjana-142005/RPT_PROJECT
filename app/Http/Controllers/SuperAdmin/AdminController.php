<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Exports\AdminExport;
use App\Http\Controllers\Controller;
use App\Mail\AdminPasswordMail;
use App\Models\Company;
use App\Models\User;
use App\Models\UserCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Excel as ExcelType;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $data['perPage'] = $perPage = $request->get('per_page', 5);
        $data['sortBy'] = $sortBy = $request->get('sort_by', 'created_at');
        $data['sortDir'] = $sortDir = $request->get('sort_dir', 'desc');
        $data['search'] = $search = $request->get('search', null);

        $query = User::where('role', 'admin');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Start date filter
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        // End date filter
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Search across name, email, and mobile
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mob_no', 'like', "%{$search}%");
            });
        }

        $allowedSorts = ['name', 'created_at', 'status'];
        if (! in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }

        $data['admins'] = $query->orderBy($sortBy, $sortDir)
            ->paginate($perPage)
            ->appends($request->query());

        return view('admin.index', $data);
    }

    public function create()
    {
        // Companies already assigned to ANY user
        $assignedCompanyIds = UserCompany::pluck('company_id')->unique();

        // Companies NOT assigned to ANY user
        $companies = Company::whereNotIn('id', $assignedCompanyIds)->get();

        return view('admin.add', [
            'title' => 'Add Admin',
            'companies' => $companies,
        ]);
    }

    public function store(Request $request)
    {
        $randomPassword = Str::random(8);

        $admin = new User;
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->password = bcrypt($randomPassword);
        $admin->mob_no = $request->mob_no ?? null;
        $admin->role = 'admin';
        $admin->company_id = $request->company_id;
        $admin->created_by = Auth::id();
        $admin->status = $request->status;
        $admin->save();

        UserCompany::create([
            'user_id' => $admin->id,
            'company_id' => $request->company_id,
            'roles' => 'admin',
        ]);

        Mail::to($admin->email)->send(new AdminPasswordMail($admin, $randomPassword));

        return redirect()->route('admin.index')->with('success', 'Admin created successfully!');
    }

    // Edit user
    public function edit($id)
    {
        $admin = User::with('company')->findOrFail($id);

        // Companies already assigned to ANY user
        $assignedCompanyIds = UserCompany::pluck('company_id')->unique();

        // Companies NOT assigned to ANY user
        $unassignedCompanies = Company::whereNotIn('id', $assignedCompanyIds)->get();

        return view('admin.edit', [
            'title' => 'Edit Admin - '.$admin->name,
            'admin' => $admin,
            'unassignedCompanies' => $unassignedCompanies,
        ]);
    }

    // Update user
    public function update(Request $request, $id)
    {

        $admin = User::findOrFail($id);

        // Update editable fields only
        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
            'mob_no' => $request->mob_no,
            'status' => $request->status,
        ]);

        // If a new company is selected, update users table and user_companies table
        if ($request->company_id) {
            // Update current company in users table
            $admin->update(['company_id' => $request->company_id]);

            // Update or insert in user_companies
            UserCompany::updateOrCreate(
                ['user_id' => $admin->id, 'company_id' => $request->company_id],
                ['roles' => 'admin'],
            );
        }

        return redirect()->route('admin.index')->with('success', 'Admin updated successfully!');
    }

    public function export(Request $request)
    {

        $filters = [
            'search' => $request->search,
            'status' => $request->status,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ];

        $date = now()->format('Y-m-d');
        $fileName = "Admin_{$date}.xlsx";


        return Excel::download(new AdminExport($filters), $fileName, ExcelType::XLSX);
    }
}
