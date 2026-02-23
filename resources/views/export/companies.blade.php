<table>
    <thead>
        <tr>
            <th><b>ID</b></th>
            <th style="font-weight: bold">Group Name</th>
            <th style="font-weight: bold">Company Name</th>
            <th style="font-weight: bold">Corporate Id Number</th>
            <th style="font-weight: bold">Is listed</th>
            <th style="font-weight: bold">Consutitution Type</th>
            <th style="font-weight: bold">Financial Year End</th>
            <th style="font-weight: bold">Status</th>
            <th style="font-weight: bold">Consolidation Applicability</th>

        </tr>
    </thead>
<tbody>
    @foreach($companies as $company)
        <tr>
            <td>{{ $company->id }}</td>
            <td>{{ ucfirst($company->group_name) }}</td>
            <td>{{ ucfirst($company->company_name) }}</td>
            <td>{{ $company->corporate_id_number }}</td>
            <td>{{ ucfirst($company->is_listed) }}</td>
            <td>{{ ucfirst($company->constitution_type) }}</td>
            <td>{{ ucfirst($company->financial_year_end) }}</td>
            <td>
                <span class="status {{ $company->status == 1 ? 'active' : 'inactive' }}">
                    {{ $company->status == 1 ? 'Active' : 'Inactive' }}
                </span>
            </td>              
            <td>{{ ucfirst($company->consolidation_applicability) }}</td>
        </tr>
    @endforeach
</tbody>
</table>
