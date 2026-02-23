@extends('layouts.app')

@section('title', 'Users List')

@section('content')

    @php
        $roleLabels = [
            'proposer' => 'Proposer',
            'management' => 'Management',
            'l1_approver' => 'L-1 Approver (CFO & Team)',
            'l2_approver' => 'L-2 Approver (CS & Team)',
        ];
    @endphp

    <div class="content">

        {{-- HEADER --}}
        <div
            class="company-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
            <div class="mb-2 mb-md-0">
                <h5>
                    Users <span class="text-muted">(List View)</span>
                </h5>
                <small>
                    Last updated on: {{ now()->format('d-m-Y') }}
                </small>
            </div>

            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-2 gap-sm-2">
                <!-- Select Company & Role -->
                <button type="button" class="btn btn-add-company" data-bs-toggle="modal"
                    data-bs-target="#selectCompanyRoleModal">
                    Select Company & Role
                </button>

                <!-- Export -->
                <button id="exportFiltered" class="btn btn-outline-secondary d-flex align-items-center gap-1"
                    style="height:38px;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m.75 12 3 3m0 0 3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    Export
                </button>

                <!-- Add User -->
                <button class="btn btn-add-company" style="height:38px;" data-bs-toggle="modal"
                    data-bs-target="#openCreateUserModal">
                    <i class="bi bi-person-add"></i> Add User
                </button>
            </div>
        </div>

        {{-- FLASH MESSAGES --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- SEARCH & FILTER --}}
        <div class="d-flex align-items-center gap-3 mb-3 flex-wrap px-3">
            <div class="flex-grow-1 position-relative">
                <i class="bi bi-search position-absolute top-50 translate-middle-y ps-3 text-muted"></i>
                <input type="text" id="searchInput" class="form-control ps-5 py-2" placeholder="Search">
            </div>
            <button class="btn btn-outline-secondary py-2" data-bs-toggle="modal" data-bs-target="#filterModal">
                <i class="bi bi-funnel me-1"></i> Filters
            </button>
        </div>

        {{-- USER TABLE --}}
        <div class="table-responsive m-3">
            <table class="table table-hover  align-middle mb-0" id="userTable">
                <thead class="table-light text-center">
                    <tr>
                        <th>S.No</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery([
                                'sort_by' => 'name',
                                'sort_dir' => request('sort_dir') === 'asc' ? 'desc' : 'asc',
                            ]) }}"
                                style="color:black;text-decoration:none;">
                                Name
                                @if (request('sort_by') === 'name')
                                    <i class="bi bi-arrow-{{ request('sort_dir') === 'asc' ? 'up' : 'down' }}-short"></i>
                                @endif
                            </a>

                        </th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery([
                                'sort_by' => 'status',
                                'sort_dir' => request('sort_dir') === 'asc' ? 'desc' : 'asc',
                            ]) }}"
                                style="color:black;text-decoration:none;">
                                Status
                                @if (request('sort_by') === 'status')
                                    <i class="bi bi-arrow-{{ request('sort_dir') === 'asc' ? 'up' : 'down' }}-short"></i>
                                @endif
                            </a>

                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery([
                                'sort_by' => 'created_at',
                                'sort_dir' => request('sort_dir') === 'asc' ? 'desc' : 'asc',
                            ]) }}"
                                style="color:black;text-decoration:none;">
                                Created On
                                @if (request('sort_by') === 'created_at')
                                    <i class="bi bi-arrow-{{ request('sort_dir') === 'asc' ? 'up' : 'down' }}-short"></i>
                                @endif
                            </a>

                        </th>
                        <th>Action</th>
                    </tr>
                </thead>


                <tbody>
                    @forelse($users as $user)
                        <tr class="text-center">
                            <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @php
                                    $allRoles = [];
                                    if ($user->UserCompanies) {
                                        foreach ($user->UserCompanies as $uc) {
                                            $ucRoles = is_array($uc->roles)
                                                ? $uc->roles
                                                : (json_decode($uc->roles, true) ?: [$uc->roles]);
                                            $allRoles = array_merge($allRoles, $ucRoles);
                                        }
                                    }
                                @endphp

                                @foreach ($allRoles as $role)
                                    @if (isset($roleLabels[$role]))
                                        <span class="user-role"
                                            data-role="{{ $role }}">{{ $roleLabels[$role] }}</span><br>
                                    @endif
                                @endforeach
                            </td>

                            {{-- <td>
                                <span class="badge {{ $user->status ? 'bg-success' : 'bg-danger' }}">
                                    {{ $user->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td> --}}

                            <td>
                                <span class="status {{ $user->status == 1 ? 'active' : 'inactive' }}">
                                    {{ $user->status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td>{{ $user->created_at->format('d-m-Y') }}</td>
                            <td>
                                <a href="{{ route('users.edit', [$company->slug, $user->id]) }}" class="text-primary">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-danger">No record found!.</td>
                        </tr>
                    @endforelse
                    {{-- No record row --}}
                    <tr id="noRecord" style="display:none">
                        <td colspan="7" class="text-center text-danger">
                            No users found!
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        {{-- Pagination & Rows per page --}}
        <div class="pagination justify-content-between mt-3 px-3">
            <div>
                <label>Rows per page:</label>
                <select id="rowsPerPage" class="form-select d-inline w-auto">
                    @foreach ([5, 10, 15, 20] as $size)
                        <option value="{{ $size }}" {{ $perPage == $size ? 'selected' : '' }}>{{ $size }}
                        </option>
                    @endforeach
                </select>
            </div>
            <nav>
                <ul class="pagination mb-0">
                    <li class="page-item {{ $users->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $users->previousPageUrl() }}">Previous</a>
                    </li>

                    @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                        <li class="page-item {{ $page == $users->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endforeach

                    <li class="page-item {{ !$users->hasMorePages() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $users->nextPageUrl() }}">Next</a>
                    </li>
                </ul>
            </nav>
        </div>

    </div>

    <!-- Select Company & Role Modal -->
    <div class="modal fade select-company-modal" id="selectCompanyRoleModal" tabindex="-1" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">

                {{-- <div class="modal-dialog modal-lg"> --}}
                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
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
                            <select id="company" name="company_id" class="form-select p-2 shadow-sm" required>
                                <option value="">Select Company</option>

                                @foreach ($companies as $company)
                                    <option value="{{ $company->company_id }}"
                                        {{ session('company_id') == $company->company_id ? 'selected' : '' }}>
                                        {{ $company->company_name }}
                                    </option>
                                @endforeach
                            </select>


                        </div>

                        <!-- Role Dropdown -->
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select id="role" name="role" class="form-select p-2 shadow-sm" required>
                                <option value="">Select Role</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg ">
                            Continue
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>


    {{-- FILTER MODAL --}}
    <div class="modal fade" id="filterModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
        data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Filter Users</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Status</label>
                        <select id="filterStatus" class="form-select" name="status">
                            <option value="">select status</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Role</label>
                        <select id="filterRole" class="form-select" name="role">
                            <option value="">All</option>
                            <option value="proposer">Proposer</option>
                            <option value="management">Management</option>
                            <option value="l1_approver">L-1 Approver (CFO & Team)</option>
                            <option value="l2_approver">L-2 Approver (CS & Team)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Start Date</label>
                        <input type="date" id="startDate" class="form-control" name="start_date">
                    </div>

                    <div class="mb-3">
                        <label>End Date</label>
                        <input type="date" id="endDate" class="form-control" name="end_date">
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary w-100" id="applyFilters">Apply</button>
                        <button class="btn btn-outline-secondary w-100" id="clearFilters">Clear</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CREATE USER MODAL --}}
    <div class="modal fade create-user-modal" id="openCreateUserModal" tabindex="-1" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">

        <div class="modal-dialog modal-md">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Add User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center p-4">
                    <a href="{{ route('users.create', $company->slug) }}" class="btn btn-outline-secondary w-100 ">
                        Add Manually
                    </a>

                    <div class="separator">
                        <hr><span>OR</span>
                        <hr>
                    </div>

                    <button class="btn btn-outline-secondary w-100 " data-bs-dismiss="modal" data-bs-toggle="modal"
                        data-bs-target="#importUserModal">
                        Import from PC
                    </button>

                    <small class="text-muted d-block">
                        <a href="{{ route('users.exportTemplate', $company->slug) }}" class="text-primary">Click here</a>
                        to download Excel template
                    </small>
                </div>

            </div>
        </div>
    </div>

    {{-- IMPORT USER MODAL --}}
    <div class="modal fade import-user-modal" id="importUserModal" tabindex="-1" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">

<div class="modal-dialog modal-lg custom-modal-height">
                <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h5 class="modal-title">Import Users</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body p-4">
                    <div id="import-alert"></div>

                    <form id="import-form" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Choose Excel file</label>
                            <input type="file" name="file" class="form-control" required>
                        </div>

                        <div class="text-start mb-3">
                            <a href="{{ route('users.exportTemplate', $company->slug) }}" class="text-primary">Click
                                here</a> to download Excel
                            template
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary m-2">Upload </button>
                            <button type="button" class="btn btn-outline-secondary m-2"
                                data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function applyFilters() {
            const search = $('#searchInput').val().toLowerCase();
            const roleFilter = $('#filterRole').val();
            const statusFilter = $('#filterStatus').val();
            const startDate = $('#startDate').val();
            const endDate = $('#endDate').val();

            let visible = 0;

            $('#userTable tbody tr').not('#noRecord').each(function() {
                const row = $(this);

                // Basic fields
                const name = row.find('td:eq(1)').text().toLowerCase();
                const email = row.find('td:eq(2)').text().toLowerCase();
                const statusText = row.find('td:eq(4)').text().trim();
                const dateText = row.find('td:eq(5)').text().trim();
                const rowDate = new Date(dateText.split('-').reverse().join('-'));

                // Role check using data-role
                const roleSpans = row.find('.user-role');
                let roleMatch = true;
                if (roleFilter) {
                    roleMatch = false;
                    roleSpans.each(function() {
                        if ($(this).data('role') === roleFilter) roleMatch = true;
                    });
                }

                // Search check (searches name, email, and role labels)
                const roleLabelText = row.find('td:eq(3)').text().toLowerCase();
                let searchMatch = true;
                if (search) {
                    searchMatch = name.includes(search) || email.includes(search) || roleLabelText.includes(search);
                }

                // Status check
                let statusMatch = true;
                if (statusFilter) {
                    statusMatch = statusText === statusFilter;
                }

                // Date check
                let startMatch = true;
                let endMatch = true;
                if (startDate) startMatch = rowDate >= new Date(startDate);
                if (endDate) endMatch = rowDate <= new Date(endDate);

                // Show row only if all conditions pass
                const show = roleMatch && searchMatch && statusMatch && startMatch && endMatch;

                row.toggle(show);
                if (show) visible++;
            });

            // Show "No users found" if nothing matches
            $('#noRecord').toggle(visible === 0);
        }

        /* LIVE SEARCH */
        $('#searchInput').on('keyup', applyFilters);

        /* MODAL APPLY */
        $('#applyFilters').on('click', function() {
            applyFilters();
            $('#filterModal').modal('hide');
        });

        /* CLEAR FILTER */
        $('#clearFilters').on('click', function() {
            $('#filterRole, #filterStatus, #startDate, #endDate').val('');
            applyFilters();
            $('#filterModal').modal('hide');
        });

        /* ROWS PER PAGE */
        $('#rowsPerPage').on('change', function() {
            const url = new URL(window.location.href);
            url.searchParams.set('per_page', this.value);
            url.searchParams.set('page', 1);
            window.location.href = url;
        });

        /* IMPORT FORM */
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('import-form');
            const alertBox = document.getElementById('import-alert');

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                alertBox.innerHTML = '';

                const formData = new FormData(form);

                fetch("{{ route('users.import', $company->slug) }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        alertBox.innerHTML = '';

                        if (data.status === 'error') {
                            let html = `<div class="alert alert-danger"><ul class="mb-0">`;

                            if (data.errors && data.errors.length > 0) {
                                data.errors.forEach(e => {
                                    html +=
                                        `<li>Row ${e.row} (${e.attribute}): ${e.errors.join(', ')}</li>`;
                                });
                            } else {
                                html += `<li>${data.message}</li>`;
                            }

                            html += `</ul></div>`;
                            alertBox.innerHTML = html;
                        }

                        if (data.status === 'success') {
                            let html = `<div class="alert alert-success">${data.message}</div>`;

                            // Show skipped rows if any
                            if (data.skipped_rows && data.skipped_rows.length > 0) {
                                html +=
                                    `<div class="alert alert-warning mt-2"><strong>Skipped Rows:</strong><ul>`;
                                data.skipped_rows.forEach((row, i) => {
                                    html += `<li>${row.row}: ${row.reason}</li>`;
                                });
                                html += `</ul></div>`;
                            }

                            alertBox.innerHTML = html;
                            form.reset();
                        }
                    })
                    .catch(() => {
                        alertBox.innerHTML =
                            `<div class="alert alert-danger">Something went wrong.</div>`;
                    });
            });
        });
        //select company and role
        document.addEventListener('DOMContentLoaded', function() {

            const companySelect = document.getElementById('company');
            const roleSelect = document.getElementById('role');

            // Values from session
            const selectedCompanyId = "{{ session('company_id') }}";
            const selectedRole = "{{ session('role') }}";

            function populateRoles(companyId) {
                roleSelect.innerHTML = '<option value="">Loading roles...</option>';

                if (!companyId) {
                    roleSelect.innerHTML = '<option value="">Select Role</option>';
                    return;
                }

                fetch(`/companies/${companyId}/roles`)
                    .then(res => res.json())
                    .then(data => {
                        roleSelect.innerHTML = '<option value="">Select Role</option>';

                        if (data.roles && data.roles.length > 0) {
                            data.roles.forEach(role => {
                                const option = document.createElement('option');
                                option.value = role;
                                option.textContent = role
                                    .replace(/_/g, ' ')
                                    .replace(/\b\w/g, l => l.toUpperCase());

                                //  auto-select role from session
                                if (role === selectedRole) {
                                    option.selected = true;
                                }

                                roleSelect.appendChild(option);
                            });

                            // Auto-select if only one role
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

            // Company change load roles
            companySelect.addEventListener('change', function() {
                populateRoles(this.value);
            });

            // Auto-select company if only one
            if (companySelect.options.length === 2) {
                companySelect.value = companySelect.options[1].value;
                populateRoles(companySelect.value);
            }

            // Load roles when modal opens (for already selected company)
            const modal = document.getElementById('selectCompanyRoleModal');
            modal.addEventListener('shown.bs.modal', function() {
                const companyId = companySelect.value || selectedCompanyId;

                if (companyId) {
                    companySelect.value = companyId;
                    populateRoles(companyId);
                }
            });
        });

        //export
        $('#exportFiltered').on('click', function() {
            const exportUrl = "{{ route('users.export', $company->slug) }}";

            const params = new URLSearchParams({
                search: $('#searchInput').val() || '',
                role: $('#filterRole').val() || '',
                status: $('#filterStatus').val() || '',
                start_date: $('#startDate').val() || '',
                end_date: $('#endDate').val() || ''
            }).toString();

            window.location.href = exportUrl + '?' + params;
        });
    </script>
@endpush
