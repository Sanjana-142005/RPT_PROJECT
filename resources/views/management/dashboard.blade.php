@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="container mt-4">
        <div class="company-header d-flex align-items-center justify-content-end mb-3">
            <button class="btn btn-add-company py-2" data-bs-toggle="modal" data-bs-target="#selectCompanyRoleModal">
                Select Role & Company
            </button>
        </div>


        {{-- <p>Welcome, <strong>{{ auth()->user()->name }}</strong>!</p> --}}
    </div>

    <!-- Modal -->
<!-- Select Company & Role Modal -->
<div class="modal fade select-company-modal" 
     id="selectCompanyRoleModal" 
     tabindex="-1" 
     aria-hidden="true" 
     data-bs-backdrop="static" 
     data-bs-keyboard="false">

    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title">Select Company & Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form method="POST" action="{{ route('set.context') }}" id="form-select">
                    @csrf

                    <!-- Company Dropdown -->
                    <div class="mb-3">
                        <label for="company" class="form-label">Company</label>
                        <select id="company" name="company_id" class="form-select shadow-sm p-2" required>
                            <option value="">Select Company</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company['company_id'] }}">
                                    {{ $company['company_name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Role Dropdown -->
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select id="role" name="role" class="form-select shadow-sm p-2" required>
                            <option value="">Select Role</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Continue</button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const companySelect = document.getElementById('company');
    const roleSelect = document.getElementById('role');

    function populateRoles(companyId) {
        roleSelect.innerHTML = '<option value="">Loading roles...</option>';

        if (!companyId) {
            roleSelect.innerHTML = '<option value="">Select Role</option>';
            return;
        }

        fetch(`/companies/${companyId}/roles`)
            .then(res => res.json())
            .then(data => {
                roleSelect.innerHTML = '';

                if (data.roles && data.roles.length > 0) {
                    const defaultOption = document.createElement('option');
                    defaultOption.value = '';
                    defaultOption.textContent = 'Select Role';
                    roleSelect.appendChild(defaultOption);

                    data.roles.forEach(role => {
                        const option = document.createElement('option');
                        option.value = role;
                        option.textContent = role.replace(/_/g, ' ')
                                                 .replace(/\b\w/g, l => l.toUpperCase());
                        roleSelect.appendChild(option);
                    });

                    if (data.roles.length === 1) {
                        roleSelect.value = data.roles[0];
                    }
                } else {
                    roleSelect.innerHTML = '<option value="">No roles available</option>';
                }
            })
            .catch(() => {
                roleSelect.innerHTML = '<option value="">Error loading roles</option>';
            });
    }

    companySelect.addEventListener('change', function() {
        populateRoles(this.value);
    });

    // Auto-select if only one company
    if (companySelect.options.length === 2) { 
        const onlyCompanyId = companySelect.options[1].value;
        companySelect.value = onlyCompanyId;
        populateRoles(onlyCompanyId);
    }
});
</script>
@endpush
