@extends('layouts.app')
<link rel="stylesheet" href="{{ asset('assets/css/editadmin.css') }}">
@section('title', $title)

@section('content')
    <div class="create-company-container">
        <!-- Header -->
        <div
            class="company-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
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
                                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">User List</a></li>
                                <li class="breadcrumb-item active" aria-current="page">User Details</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <div class="header-right">
                <button class="edit-company-btn" id="EditUser">
                    <i class="bi bi-pencil-square"></i> Edit User
                </button>
            </div>
        </div>

        <!-- Messages -->
        @if (session('success'))
            <div style="color: green;">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div style="color: red;">{{ session('error') }}</div>
        @endif

        <div class="container company-body m-2">
            <form method="POST" action="{{ route('admin.update', $admin->id) }}" id="editUserForm">
                @csrf
                @method('PUT')

                {{-- Admin Name --}}
                <div class="row my-4 mt-2">
                    <div class="col-md-3">
                        <label> Name <span class="required">*</span></label>
                        <span class="helper-text">250 alphanumeric characters</span>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control" value="{{ old('name', $admin->name) }}"
                            disabled>
                    </div>
                </div>
                <hr>

                {{-- Admin Mobile --}}
                <div class="row my-4">
                    <div class="col-md-3">
                        <label> Mobile Number<span class="required">*</span></label>
                        <span class="helper-text">10-digit numeric value</span>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="mob_no" class="form-control"
                            value="{{ old('mob_no', $admin->mob_no) }}" disabled>
                    </div>
                </div>
                <hr>

                {{-- Admin Email --}}
                <div class="row my-4">
                    <div class="col-md-3">
                        <label> Email <span class="required">*</span></label>
                        <span class="helper-text">Max. 50 alphanumeric characters with special character</span>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}"
                            disabled>
                    </div>
                </div>
                <hr>

                {{-- Assigned Company --}}
                <div class="row my-4">
                    <div class="col-md-3">
                        <label>Assigned Company</label>
                        <span class="helper-text">Current company of this user</span>
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control assigned-company"
                            value="{{ $admin->company->company_name ?? 'Not Assigned' }}" disabled>
                    </div>
                </div>
                <hr>

                {{-- Unassigned Companies --}}
                <div class="row my-4">
                    <div class="col-md-3">
                        <label>Unassigned Companies</label>
                        <span class="helper-text">Select companies to assign to this user</span>
                    </div>
                    <div class="col-md-6">
                        <select class="form-select" name="company_id" disabled>
                            <option value="">Select Company</option>
                            @foreach ($unassignedCompanies as $company)
                                @if ($company->id != $admin->company_id)
                                    <option value="{{ $company->id }}">{{ $company->company_name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>
                <hr>

                {{-- Status --}}
                <div class="row my-4">
                    <div class="col-md-3">
                        <label>Status</label>
                        <span class="helper-text">Shows if the user is currently active or inactive</span>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch big-switch">
                            <input type="hidden" name="status" value="0">
                            <input type="checkbox" class="form-check-input" name="status" value="1"
                                {{ $admin->status ? 'checked' : '' }} disabled>
                            <label class="form-check-label m-2">Active</label>
                        </div>
                    </div>
                </div>

                {{-- Form Buttons --}}
                <div class="row my-4 mt-4" id="formButtons" style="display:none;">
                    <div
                        class="col-12 col-md-9 d-flex flex-column flex-md-row justify-content-center justify-content-md-start gap-2">
                        <button type="submit" class="btn btn-primary px-5">Save</button>
                        <button type="reset" class="btn btn-outline-secondary px-5 ">Clear</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            // Keep assigned company disabled
            $('.assigned-company').prop('disabled', true);

            // Enable other fields on Edit button click
            $('#EditUser').on('click', function() {
                $('#editUserForm').find('input, select').not('.assigned-company').prop('disabled', false);
                $('#formButtons').slideDown();
            });
        });
    </script>
@endpush