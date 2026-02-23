<link rel="stylesheet" href="{{ asset('assets/css/editcompany.css') }}">
@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="create-company-container">

        <!-- HEADER -->
        <div class="company-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
            <div class="header-left">
                <a href="{{ url()->previous() }}">
                    <i class="bi bi-chevron-compact-left" style="font-size:24px;"></i>
                </a>
                <div class="header-text">
                    <div class="company-type">
                        <h5>{{ $title }}</h5>
                    </div>
                    <div class="header-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('company.index') }}">Companies List</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Company Details
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="header-right">
                <button type="button" class="edit-company-btn" id="editcompany">
                    <i class="bi bi-pencil-square"></i> Edit Company
                </button>
            </div>
        </div>
    </div>


    <!-- BODY -->
    <div class="container company-body m-2">
        <form id="editCompanyForm" action="{{ route('company.update', $company->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Group Name -->
            <div class="row my-4 mt-2">
                <div class="col-md-3">
                    <label>Group Name <span class="required">*</span></label>
                    <span class="helper-text"> Name of the group to which a company relates</span>
                </div>
                <div class="col-md-6">
                    <input type="text" name="group_name" class="form-control"
                        value="{{ old('group_name', $company->group_name) }}" disabled>
                </div>
            </div>
            <hr>

            <!-- Company Name -->
            <div class="row my-4">
                <div class="col-md-3">
                    <label>Company Name <span class="required">*</span></label>
                    <span class="helper-text">Legal name of the company</span>
                </div>
                <div class="col-md-6">
                    <input type="text" name="company_name" class="form-control"
                        value="{{ old('company_name', $company->company_name) }}" disabled>
                </div>
            </div>
            <hr>

            <!-- CIN -->
            <div class="row my-4">
                <div class="col-md-3">
                    <label> Corporate Identification Number (CIN) <span class="required">*</span></label><span
                        class="helper-text">
                        Unique identification number assigned to the company
                    </span>
                </div>
                <div class="col-md-6">
                    <input type="text" name="corporate_id_number" class="form-control"
                        value="{{ old('corporate_id_number', $company->corporate_id_number) }}" disabled>
                </div>
            </div>
            <hr>

            <!-- Listed -->
            <div class="row my-4">
                <div class="col-md-3">
                    <label>Company Listed</label> <span class="helper-text"> Indicates whether the company is listed on
                        stock exchanges</span>

                </div>
                <div class="col-md-6">
                    <select name="is_listed" class="form-select" disabled>
                        <option value="listed" {{ $company->is_listed == 'listed' ? 'selected' : '' }}>Listed</option>
                        <option value="unlisted" {{ $company->is_listed == 'unlisted' ? 'selected' : '' }}>Unlisted
                        </option>
                    </select>
                </div>
            </div>
            <hr>

            <!-- Constitution -->
            <div class="row my-4">
                <div class="col-md-3">
                    <label>Constitution Type</label><span class="helper-text">
                        Classification of the company
                    </span>
                </div>
                <div class="col-md-6">
                    <select name="constitution_type" class="form-select" disabled>
                        <option value="public" {{ $company->constitution_type == 'public' ? 'selected' : '' }}>Public
                        </option>
                        <option value="private" {{ $company->constitution_type == 'private' ? 'selected' : '' }}>
                            Private</option>
                    </select>
                </div>
            </div>
            <hr>

            <!-- Financial Year -->
            <div class="row my-4">
                <div class="col-md-3">
                    <label>Financial Year Ending</label><span class="helper-text">
                        The finacial year-end date for the company
                    </span>
                </div>
                <div class="col-md-6">
                    <select name="financial_year_end" class="form-select" disabled>
                        <option value="31st March" {{ $company->financial_year_end == '31st March' ? 'selected' : '' }}>
                            31st March
                        </option>
                        <option value="31st December"
                            {{ $company->financial_year_end == '31st December' ? 'selected' : '' }}>
                            31st December
                        </option>
                    </select>
                </div>
            </div>
            <hr>

            <!-- Status -->
            <div class="row my-4">
                <div class="col-md-3">
                    <label>Status</label><span class="helper-text">
                        Shows if the company is currently active or inactive
                    </span>
                </div>
                <div class="col-md-6">
                    <div class="form-check form-switch big-switch">
                        <input type="hidden" name="status" value="0">
                        <input class="form-check-input" type="checkbox" name="status" value="1"
                            {{ old('status', $company->status ?? 0) ? 'checked' : '' }}>
                        <label class="form-check-label m-2">Active</label>
                    </div>
                </div>
            </div>
            <hr>

            <!-- Consolidation -->
            <div class="row my-4">
                <div class="col-md-3">
                    <label>Consolidation Applicable</label><span class="helper-text">Specifies if the company having
                        subsidiaries or associates,etc...
                    </span>
                </div>
                <div class="col-md-6">
                    <select name="consolidation_applicability" class="form-select" disabled>
                        <option value="yes" {{ $company->consolidation_applicability == 'yes' ? 'selected' : '' }}>
                            Yes</option>
                        <option value="no" {{ $company->consolidation_applicability == 'no' ? 'selected' : '' }}>No
                        </option>
                    </select>
                </div>
            </div>
            <hr>

            <!-- BUTTONS -->
            <div class="row mt-4" id="formButtons" style="display:none;">
                <div class="col-12 col-md-9 d-flex flex-column flex-md-row justify-content-center justify-content-md-start gap-2">
                    <button type="submit" class="btn btn-primary px-5">
                        Save
                    </button>
                    <button type="reset" class="btn btn-outline-secondary px-5">
                        Clear
                    </button>
                </div>
            </div>
        </form>
    </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#editcompany').on('click', function() {
                $('#editCompanyForm').find('input, select, textarea').prop('disabled', false);
                $('#formButtons').slideDown();
            });
        });
    </script>
@endpush
