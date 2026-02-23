@extends('layouts.app')

@section('title', 'Admins List')

@section('content')
    <div class="content">

        {{-- Header --}}
        <div
            class="company-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
            <!-- Left: Title and date -->
            <div class="mb-2 mb-md-0">
                <h5>Users <span class="text-muted">(List View)</span></h5>
                <small>Last updated on: {{ now()->format('d-m-Y') }}</small>
            </div>

            <!-- Right: Buttons -->
            <div class="d-flex flex-column flex-sm-row gap-2">
                <button type="button" class="btn btn-outline-secondary" onclick="exportAdmin()">
                    <i class="bi bi-file-earmark-arrow-down"></i> Export
                </button>
                <a href="{{ route('admin.create') }}" class="btn btn-add-company">
                    <i class="bi bi-person-fill-add"></i> Add User
                </a>
            </div>
        </div>

        {{-- Messages --}}
        @if (session('success'))
            <div style="color: green; margin:2%">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div style="color: red;">{{ session('error') }}</div>
        @endif

        {{-- Search & Filter --}}
        <div class="d-flex flex-wrap align-items-center gap-3 mb-3 px-3">
            <div class="flex-grow-1 position-relative">
                <i class="bi bi-search position-absolute top-50 translate-middle-y ps-3 text-muted"></i>
                <input type="text" id="searchInput" class="form-control ps-5 py-2" placeholder="Search">
            </div>
            <button class="btn btn-outline-secondary py-2 flex-shrink-0" data-bs-toggle="modal"
                data-bs-target="#filterModal">
                <i class="bi bi-funnel me-1"></i> Filters
            </button>
        </div>

        {{-- Table --}}
        <div class="table-card-wrapper">
            <div class="table-card">
                <table class="table table-hover align-middle mb-0" id="adminTable">
                    <thead>
                        <tr>
                            <th class="text-center align-middle">S.no</th>
                            <th class="sortable text-center align-middle">Name</th>
                            <th class="text-center align-middle">Email</th>
                            <th class="text-center align-middle">Mobile Number</th>
                            <th class="sortable text-center align-middle">Status</th>
                            <th class="sortable text-center align-middle">Created On</th>
                            <th class="text-center align-middle">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($admins as $admin)
                            <tr data-status="{{ $admin->status }}" data-date="{{ $admin->created_at->format('Y-m-d') }}">
                                <td>{{ $loop->iteration + ($admins->currentPage() - 1) * $admins->perPage() }}</td>
                                <td>{{ $admin->name }}</td>
                                <td>{{ $admin->email }}</td>
                                <td>{{ $admin->mob_no }}</td>
                                <td>
                                    <span class="status {{ $admin->status == 1 ? 'active' : 'inactive' }}">
                                        {{ $admin->status == 1 ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ $admin->created_at->format('d-m-Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.edit', $admin->id) }}"><i class="bi bi-eye-fill"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-danger">No record found</td>
                            </tr>
                        @endforelse

                        <tr id="notFound" style="display:none;">
                            <td colspan="7" class="text-center text-danger">No record found!</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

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
                    <li class="page-item {{ $admins->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $admins->previousPageUrl() }}">Previous</a>
                    </li>

                    @foreach ($admins->getUrlRange(1, $admins->lastPage()) as $page => $url)
                        <li class="page-item {{ $page == $admins->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endforeach

                    <li class="page-item {{ !$admins->hasMorePages() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $admins->nextPageUrl() }}">Next</a>
                    </li>
                </ul>
            </nav>
        </div>

    </div>

    {{-- Filter Modal --}}
    <div class="modal fade" id="filterModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Filter Users</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-4">Status</div>
                        <div class="col-md-8">
                            <select id="filterStatus" class="form-select">
                                <option value="">Select</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-4">Start Date</div>
                        <div class="col-md-8">
                            <input type="date" id="startDate" class="form-control">
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-4">
                        <div class="col-md-4">End Date</div>
                        <div class="col-md-8">
                            <input type="date" id="endDate" class="form-control">
                        </div>
                    </div>
                    <div class="d-flex gap-3 justify-content-start">
                        <button class="btn btn-primary px-5" onclick="applyAdminFilters()">Apply</button>
                        <button class="btn btn-outline-danger px-5" onclick="clearAdminFilters()">Clear</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script>
        // Search & Filter
        $('#searchInput').on('keyup', function() {
            applyAdminFilters();
        });

        function applyAdminFilters() {
            const search = $('#searchInput').val().toLowerCase();
            const status = $('#filterStatus').val();
            const startDate = $('#startDate').val();
            const endDate = $('#endDate').val();

            let visible = 0;

            $('#adminTable tbody tr').not('#notFound').each(function() {
                const row = $(this);
                const text = row.text().toLowerCase();
                const rowStatus = row.data('status')?.toString();
                const rowDate = row.data('date');

                let show = true;

                if (search && !text.includes(search)) show = false;
                if (status && rowStatus !== status) show = false;
                if (startDate && rowDate < startDate) show = false;
                if (endDate && rowDate > endDate) show = false;

                row.toggle(show);
                if (show) visible++;
            });

            $('#notFound').toggle(visible === 0);
            $('#filterModal').modal('hide');
        }

        function clearAdminFilters() {
            $('#filterStatus').val('');
            $('#startDate').val('');
            $('#endDate').val('');
            $('#searchInput').val('');
            $('#adminTable tbody tr').not('#notFound').show();
            $('#notFound').hide();
        }

        // Rows per page
        $('#rowsPerPage').change(function() {
            const url = new URL(window.location.href);
            url.searchParams.set('per_page', this.value);
            url.searchParams.delete('page');
            window.location.href = url.toString();
        });

        // Export
        function exportAdmin() {
            const params = new URLSearchParams({
                search: $('#searchInput').val(),
                status: $('#filterStatus').val(),
                start_date: $('#startDate').val(),
                end_date: $('#endDate').val()
            });

            window.location.href = `{{ route('admin.export') }}?` + params.toString();
        }
    </script>
@endpush
