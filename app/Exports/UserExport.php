<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UserExport implements FromCollection, WithHeadings
{
    protected $companyId;

    protected $filters;

    public function __construct($companyId, $filters)
    {
        $this->companyId = $companyId;
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = User::query()
            ->where('company_id', $this->companyId)
            ->whereNotIn('role', ['superadmin', 'admin'])
            ->with('UserCompanies');

        /**  SEARCH */
        if (! empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            });
        }

        /**  ROLE FILTER */
        if (! empty($this->filters['role'])) {
            $role = $this->filters['role'];

            $query->whereHas('UserCompanies', function ($q) use ($role) {
                $q->where('roles', $role);   
            });
        }

        /**  STATUS FILTER */
        if (! empty($this->filters['status'])) {
            $status = strtolower($this->filters['status']) === 'active' ? 1 : 0;
            $query->where('status', $status);
        }

        /**  DATE FILTER */
        if (! empty($this->filters['start_date'])) {
            $query->whereDate('created_at', '>=', $this->filters['start_date']);
        }

        if (! empty($this->filters['end_date'])) {
            $query->whereDate('created_at', '<=', $this->filters['end_date']);
        }

        $users = $query->get();

        // dd($users);

        return $users->map(function ($user) {
            $roles = $user->UserCompanies->pluck('roles');

            return [
                'Name' => $user->name,
                'Email' => $user->email,
                'Status' => $user->status ? 'Active' : 'Inactive',
                'Role' => $this->filters['role']
                    ? $this->formatRoles([$this->filters['role']])
                    : $this->formatRoles($roles),
                'Date' => $user->created_at->format('Y-m-d'),
            ];
        });

    }

    protected function formatRoles($roles)
    {
        $roleMap = [
            'l1_approver' => 'L-1 Approver (CFO & Team)',
            'l2_approver' => 'L-2 Approver (CS & Team)',
            'proposer' => 'Proposer',
            'management' => 'Management',
        ];

        return collect($roles)
            ->map(function ($role) use ($roleMap) {
                return $roleMap[$role] ?? ucfirst(str_replace('_', ' ', $role));
            })
            ->unique()
            ->implode(', ');
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Status',
            'Role',
            'Date',
        ];
    }
}
