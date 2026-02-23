    @extends('layouts.app')

    @section('title', 'Companies')

    @section('content')
        <div class="content">

            <div
                class="company-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
                <!-- Left: Title and date -->
                <div class="mb-2 mb-md-0">
                    <h5>Companies <span class="text-muted">(List View)</span></h5>
                    <small>Last updated on: {{ now()->format('d-m-Y') }}</small>
                </div>

                <!-- Right: Buttons -->
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <button type="button" class="btn btn-outline-secondary" onclick="exportCompanies()">
                        <i class="bi bi-file-earmark-arrow-down"></i> Export
                    </button>

                    <a href="{{ route('company.create') }}" class="btn btn-add-company">
                        <i class="bi bi-person-fill-add"></i> Add Company
                    </a>
                </div>
            </div>



            @if (session('success'))
                <div style="color: green; margin:2%">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div style="color: red;">
                    {{ session('error') }}
                </div>
            @endif
<div class="d-flex flex-wrap align-items-center gap-3 mb-3 px-3">
    <!-- Search Input -->
    <div class="flex-grow-1 position-relative">
        <i class="bi bi-search position-absolute top-50 translate-middle-y ps-3 text-muted"></i>
        <input type="text" id="searchinput" class="form-control ps-5 py-2" placeholder="Search">
    </div>

    <!-- Filter Button -->
    <button class="btn btn-outline-secondary py-2 flex-shrink-0" data-bs-toggle="modal" data-bs-target="#openFilterModal">
        <i class="bi bi-funnel me-1"></i> Filters
    </button>
</div>

            <div class="table-card-wrapper">
                <div class="table-card">
                    <table class="table table-hover   align-middle mb-0" id="companyTable">
                        <thead>
                            <tr>
                                <th class="text-center align-middle">S.no</th>

                                <th class="sortable text-center align-middle">
                                    <a href="{{ route(
                                        'company.index',
                                        array_merge(request()->query(), [
                                            'sort_by' => 'company_name',
                                            'sort_dir' => ($sortBy ?? '') === 'company_name' && ($sortDir ?? '') === 'asc' ? 'desc' : 'asc',
                                        ]),
                                    ) }}"
                                        class="d-inline-flex align-items-center gap-1 text-dark text-decoration-none">
                                        <span>Company Name</span>
                                        @if (($sortBy ?? '') === 'company_name')
                                            <i class="bi bi-arrow-{{ $sortDir === 'asc' ? 'up' : 'down' }}"></i>
                                        @else
                                            <i class="bi bi-arrow-down-up text-muted"></i>
                                        @endif
                                    </a>
                                </th>

                                <th class="text-center align-middle">Constitution Type</th>

                                <th class="text-center align-middle">Listed</th>

                                <th class="sortable text-center align-middle">
                                    <a href="{{ route(
                                        'company.index',
                                        array_merge(request()->query(), [
                                            'sort_by' => 'created_at',
                                            'sort_dir' => ($sortBy ?? '') === 'created_at' && ($sortDir ?? '') === 'asc' ? 'desc' : 'asc',
                                        ]),
                                    ) }}"
                                        class="d-inline-flex align-items-center gap-1 text-dark text-decoration-none">
                                        <span>Created On</span>
                                        @if (($sortBy ?? '') === 'created_at')
                                            <i class="bi bi-arrow-{{ $sortDir === 'asc' ? 'up' : 'down' }}"></i>
                                        @else
                                            <i class="bi bi-arrow-down-up text-muted"></i>
                                        @endif
                                    </a>
                                </th>

                                <th class="sortable text-center align-middle">
                                    <a href="{{ route(
                                        'company.index',
                                        array_merge(request()->query(), [
                                            'sort_by' => 'status',
                                            'sort_dir' => ($sortBy ?? '') === 'status' && ($sortDir ?? '') === 'asc' ? 'desc' : 'asc',
                                        ]),
                                    ) }}"
                                        class="d-inline-flex align-items-center gap-1 text-dark text-decoration-none">
                                        <span>Status</span>
                                        @if (($sortBy ?? '') === 'status')
                                            <i class="bi bi-arrow-{{ $sortDir === 'asc' ? 'up' : 'down' }}"></i>
                                        @else
                                            <i class="bi bi-arrow-down-up text-muted"></i>
                                        @endif
                                    </a>
                                </th>

                                <th class="text-center align-middle">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($companies as $company)
                                <tr data-status="{{ $company->status }}"
                                    data-constitution="{{ strtolower($company->constitution_type) }}"
                                    data-date="{{ $company->created_at->format('Y-m-d') }}">
                                    <td>{{ $loop->iteration + ($companies->currentPage() - 1) * $companies->perPage() }}
                                    </td>
                                    <td>{{ $company->company_name }}</td>
                                    <td>{{ $company->constitution_type }}</td>
                                    <td>{{ $company->is_listed }}</td>
                                    <td>{{ $company->created_at->format('d-m-Y') }}</td>
                                    <td>
                                        <span class="status {{ $company->status == 1 ? 'active' : 'inactive' }}">
                                            {{ $company->status == 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('company.edit', $company->id) }}">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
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
            <div class="pagination justify-content-between">
                <div>
                    <label>Rows per page:</label>
                    <select id="rowsPerPage" class="form-select d-inline w-auto">
                        @foreach ([5, 10, 15, 20] as $size)
                            <option value="{{ $size }}" {{ $perPage == $size ? 'selected' : '' }}>
                                {{ $size }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <nav>
                    <ul class="pagination mb-0">
                        <li class="page-item {{ $companies->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $companies->previousPageUrl() }}">Previous</a>
                        </li>

                        @foreach ($companies->getUrlRange(1, $companies->lastPage()) as $page => $url)
                            <li class="page-item {{ $page == $companies->currentPage() ? 'active' : '' }}">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endforeach

                        <li class="page-item {{ !$companies->hasMorePages() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $companies->nextPageUrl() }}">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
        <div class="modal fade" id="openFilterModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
            data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Filter Companies</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="row mb-3">
                            <div class="col-md-4">Status</div>
                            <div class="col-md-8">
                                <select id="filterStatus" class="form-select" name="status">
                                    <option value="">Select</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <hr>
                        <div class="row mb-3">
                            <div class="col-md-4">Constitution</div>
                            <div class="col-md-8">
                                <select id="filterConstitution" class="form-select" name="Constitution_type">
                                    <option value="">Select</option>
                                    <option value="public">Public</option>
                                    <option value="private">Private</option>
                                </select>
                            </div>
                        </div>
                        <hr>
                        <div class="row mb-3">
                            <div class="col-md-4">Start Date</div>
                            <div class="col-md-8">
                                <input type="date" id="startDate" class="form-control" name="start_date">
                            </div>
                        </div>
                        <hr>
                        <div class="row mb-4">
                            <div class="col-md-4">End Date</div>
                            <div class="col-md-8">
                                <input type="date" id="endDate" class="form-control" name="end_date">
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex gap-3 justify-content-start">
                            <button class="btn btn-primary px-5" onclick="applyFilters()">Apply</button>
                            <button class="btn btn-outline-danger px-5" onclick="clearFilters()">Clear</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    @endsection

    @push('script')
        <script>
            // search
            $('#searchinput').on('keyup', function() {
                applyAllFilters();
            });

            // Rows per page change
            $('#rowsPerPage').change(function() {
                const url = new URL(window.location.href);
                url.searchParams.set('per_page', this.value);
                url.searchParams.set('page', 1);
                window.location.href = url.toString();
            });

            function applyFilters() {
                applyAllFilters();
                $('#openFilterModal').modal('hide');
            }

            function clearFilters() {
                $('#filterStatus').val('');
                $('#filterConstitution').val('');
                $('#startDate').val('');
                $('#endDate').val('');
                $('#searchinput').val('');

                $('#companyTable tbody tr').not('#notFound').show();
                $('#notFound').hide();
            }

            function applyAllFilters() {
                const search = $('#searchinput').val().toLowerCase();
                const status = $('#filterStatus').val();
                const constitution = $('#filterConstitution').val();
                const startDate = $('#startDate').val();
                const endDate = $('#endDate').val();

                let visible = 0;

                $('#companyTable tbody tr').not('#notFound').each(function() {
                    const row = $(this);
                    const text = row.text().toLowerCase();
                    const rowStatus = row.data('status')?.toString();
                    const rowConstitution = row.data('constitution');
                    const rowDate = row.data('date');

                    let show = true;

                    if (search && !text.includes(search)) show = false;
                    if (status && rowStatus !== status) show = false;
                    if (constitution && rowConstitution !== constitution) show = false;
                    if (startDate && rowDate < startDate) show = false;
                    if (endDate && rowDate > endDate) show = false;

                    row.toggle(show);
                    if (show) visible++;
                });

                $('#notFound').toggle(visible === 0);
            }
            //export
            function exportCompanies() {
                const params = new URLSearchParams({
                    search: $('#searchinput').val(),
                    status: $('#filterStatus').val(),
                    Constitution_type: $('#filterConstitution').val(),
                    start_date: $('#startDate').val(),
                    end_date: $('#endDate').val(),
                });

                window.location.href = `{{ route('company.export') }}?` + params.toString();
            }
        </script>
    @endpush
