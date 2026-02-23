<table>
    <thead>
        <tr>
            <th><b>ID</b></th>
            <th style="font-weight: bold"> Name</th>
            <th style="font-weight: bold"> Mobile Number</th>
            <th style="font-weight: bold"> Email </th>
            <th style="font-weight: bold">Company</th>
            <th style="font-weight: bold">Status</th>

        </tr>
    </thead>
    <tbody>
        @foreach ($admins as $Admin)
            <tr>
                <td>{{ $Admin->id }}</td>
                <td>{{ ucfirst($Admin->name) }}</td>
                <td>{{ $Admin->mob_no }}</td>
                <td>{{ $Admin->email }}</td>
                <td>{{ $Admin->company->company_name ?? '-' }} </td>
                <td>
                    <span class="status {{ $Admin->status == 1 ? 'active' : 'inactive' }}">
                        {{ $Admin->status == 1 ? 'Active' : 'Inactive' }}
                    </span>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
