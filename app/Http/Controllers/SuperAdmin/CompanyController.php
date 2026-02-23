<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Exports\CompanyExport;
use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Excel as ExcelType;
use Maatwebsite\Excel\Facades\Excel;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $data['perPage'] = $perPage = $request->get('per_page', 5);
        $data['sortBy'] = $sortBy = $request->get('sort_by', 'created_at');
        $data['sortDir'] = $sortDir = $request->get('sort_dir', 'desc');

        $allowedSorts = ['company_name', 'created_at', 'status'];
        if (! in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }

        // Start query
        $query = Company::query();

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('constitution')) {
            $query->where('constitution_type', $request->constitution);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Sorting
        $query->orderBy($sortBy, $sortDir);

        // Pagination with all query strings preserved
        $data['companies'] = $query->paginate($perPage)->withQueryString();

        return view('company.index', $data);
    }

    public function create()
    {
        return view('company.add', ['title' => 'Add Company']);
    }

    public function store(Request $request)
    {

        $company = new Company;
        $company->fill($request->all());
        $company->slug = Str::slug($company->company_name);
        $company->save();

        return redirect()->route('company.index')->with('success', 'Company Created Successfully!');
    }

    public function edit($id)
    {
        $company = Company::findOrFail($id);

        return view('company.edit', ['title' => 'Edit Company - '.$company->company_name], compact('company'));
    }

    public function update(Request $request, $id)
    {

        $company = Company::findOrFail($id);
        $company->fill($request->all());
        $company->save();

        return redirect()->route('company.index')->with('success', 'Company Updated Successfully!');
    }

    public function export(Request $request)
{
    $filters = [
        'search' => $request->search,
        'status' => $request->status,
        'Constitution_type' => $request->Constitution_type,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
    ];


    $date = now()->format('Y-m-d');
    $fileName = "company_{$date}.xlsx";

    return Excel::download(new CompanyExport($filters), $fileName);
}

}
