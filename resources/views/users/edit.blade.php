<link rel="stylesheet" href="{{ asset('assets/css/editadmin.css') }}" />

@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <div class="create-company-container">

        {{-- HEADER --}}
        <div class="company-header">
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
                                    <a href="{{ route('users.index', ['company' => auth()->user()->company->slug]) }}">
                                        User List
                                    </a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">User Details</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <div>
                <button type="button" class="edit-company-btn" id="EditUser">
                    <i class="bi bi-pencil-square"></i> Edit User
                </button>
            </div>
        </div>
    </div>
    {{-- FORM --}}
    <div class="container mt-3 p-4 bg-white rounded shadow-sm" style="max-width:1060px;">
        <form id="editUserForm" action="{{ route('users.update', ['company' => $company->slug, 'id' => $user->id]) }}"
            method="POST">
            @csrf
            @method('PUT')

            {{-- Name --}}
            <div class="row my-3 mt-2">
                <div class="col-md-3">
                    <label>Name <span class="required">*</span></label>
                    <span class="helper-text">Enter the full name as per document</span>
                </div>
                <div class="col-md-6">
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}"
                        disabled>
                </div>
            </div>
            <hr>

            {{-- Mobile --}}
            <div class="row my-3">
                <div class="col-md-3">
                    <label>Mobile Number <span class="required">*</span></label>
                    <span class="helper-text">Enter the applicable mobile number</span>
                </div>
                <div class="col-md-6">
                    <input type="text" name="mob_no" class="form-control" value="{{ old('mob_no', $user->mob_no) }}"
                        disabled>
                </div>
            </div>
            <hr>

            {{-- Email --}}
            <div class="row my-3">
                <div class="col-md-3">
                    <label>Email ID <span class="required">*</span></label>
                    <span class="helper-text">Enter the company sanctioned email address</span>
                </div>
                <div class="col-md-6">
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}"
                        disabled>
                </div>
            </div>
            <hr>

            {{-- Roles --}}
            <div class="row my-3">
                <div class="col-md-3">
                    <label>Roles <span class="required">*</span></label>
                    <span class="helper-text">Selectone or multiple applicable roles</span>
                </div>
                <div class="col-md-6">
                    <select id="rolesSelect" class="form-select form-select-solid w-100 p-0" name="roles[]" multiple disabled>
                        @foreach ($availableRoles as $role)
                            <option value="{{ $role }}" {{ in_array($role, $assignedRoles) ? 'selected' : '' }}>
                                {{ ucwords(str_replace('_', ' ', $role)) }} <!-- e.g. L1 Approver -->
                            </option>
                        @endforeach
                    </select>

                </div>
            </div>

            {{-- Department --}}
            
            <div class="row my-3" id="department-row"
                style="{{ in_array('proposer', $assignedRoles) ? '' : 'display:none' }}">
                <div class="col-md-3">
                    <label>Department <span class="required">*</span></label>
                    <span class="helper-text">Enter the Department Name if Proposer is the role</span>
                </div>
                <div class="col-md-6">
                    <input type="text" name="department" class="form-control"
                        value="{{ old('department', $user->department) }}" disabled>
                </div>
            </div>
            <hr>

            {{-- Status --}}
            <div class="row my-3">
                <div class="col-md-3">
                    <label>Status <span class="required">*</span></label>
                    <span class="helper-text">Choose the applicable status of the role</span>
                </div>
                <div class="col-md-6">
                    <div class="form-check form-switch big-switch">
                        <input type="hidden" name="status" value="0">
                        <input class="form-check-input" type="checkbox" name="status" value="1"
                            {{ $user->status ? 'checked' : '' }} disabled>
                        <label class="form-check-label m-2">Active</label>
                    </div>
                </div>
            </div>
            <hr>

            {{-- Action Buttons --}}
            <div class="row my-3 mt-2" id="actionButtons" style="display:none;">
                <div class="col-12 col-md-9 d-flex flex-column flex-md-row justify-content-center justify-content-md-start gap-2">
                    <button type="submit" class="btn btn-primary px-5">Save</button>
                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-5">Cancel</a>
                </div>
            </div>

        </form>
    </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {

            // Initialize selectpicker only once
            $('#rolesSelect').selectpicker({
                noneSelectedText: 'Select Role'
            });

            // Function to toggle department field
            function toggleDepartment() {
                let roles = $('#rolesSelect').val() || [];
                $('#department-row').toggle(roles.includes('proposer'));
            }

            toggleDepartment(); // Initial toggle

            // Enable form on Edit click
            $('#EditUser').one('click', function() {
                // Enable all inputs/selects
                $('#editUserForm').find('input, select, textarea').prop('disabled', false);

                // Instead of refresh, destroy and re-initialize safely
                $('#rolesSelect').selectpicker('destroy').selectpicker({
                    noneSelectedText: 'Select Role'
                });

                $('#actionButtons').show();
                toggleDepartment();
            });

            // Listen for role changes properly
    $('#rolesSelect').on('change changed.bs.select', toggleDepartment);
        });
    </script>
@endpush
