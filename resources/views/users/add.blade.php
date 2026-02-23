<link rel="stylesheet" href="{{ asset('assets/css/createuser.css') }}" />
@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="create-company-container">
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
        </div>

        <div class="container m-3"
            style=" max-width: 1060px;padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
            <form action="{{ route('users.store', ['company' => auth()->user()->company->slug]) }}" method="POST"
                id="Add-User-Form">
                @csrf

                {{-- Name --}}
                <div class="row my-4 mt-2">
                    <div class="col-md-3">
                        <label>Name <span class="required">*</span></label>
                        <span class="helper-text">Enter the full name as per document</span>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control" placeholder="Enter the User Name"
                            value="{{ old('name') }}">
                    </div>
                </div>
                <hr>

                {{-- Mobile Number --}}
                <div class="row my-4">
                    <div class="col-md-3">
                        <label>Mobile Number <span class="required">*</span></label>
                        <span class="helper-text">Enter the applicable mobile number</span>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="mob_no" class="form-control" placeholder="Enter the Mobile Number"
                            value="{{ old('mob_no') }}">
                    </div>
                </div>
                <hr>

                {{-- Email --}}
                <div class="row my-4">
                    <div class="col-md-3">
                        <label>Email ID <span class="required">*</span></label>
                        <span class="helper-text">Enter the company sanctioned email address</span>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control" placeholder="Enter Email Address"
                            value="{{ old('email') }}">
                    </div>
                </div>
                <hr>

                {{-- Roles --}}
                {{-- <div class="row mb-4">
                    <div class="col-md-3">
                        <label>Role <span class="required">*</span></label>
                        <span class="helper-text">Select one or multiple applicable roles</span>
                    </div>
                    <div class="col-md-6">
                        <select class="form-select form-select-solid w-100" name="roles[]" multiple data-live-search="true">
                            <option value="proposer" {{ collect(old('roles'))->contains('proposer') ? 'selected' : '' }}>
                                Proposer</option>
                            <option value="l1_approver"
                                {{ collect(old('roles'))->contains('l1_approver') ? 'selected' : '' }}>L-1 Approver (CFO &
                                Team)</option>
                            <option value="l2_approver"
                                {{ collect(old('roles'))->contains('l2_approver') ? 'selected' : '' }}>L-2 Approver (CS &
                                Team)</option>
                            <option value="management"
                                {{ collect(old('roles'))->contains('management') ? 'selected' : '' }}>Management</option>
                        </select>
                    </div>
                </div> --}}

                <div class="row my-4">
                    <div class="col-md-3">
                        <label class="form-label">
                            Roles <span class="required">*</span>
                        </label>
                        <span class="text-muted small d-block">
                            Select one or multiple applicable roles
                        </span>
                    </div>

                    <div class="col-md-6">
                        <select class="form-select w-100 p-0" name="roles[]" id="roles" multiple>
                            <option value="proposer" {{ collect(old('roles'))->contains('proposer') ? 'selected' : '' }}>
                                Proposer
                            </option>

                            <option value="l1_approver"
                                {{ collect(old('roles'))->contains('l1_approver') ? 'selected' : '' }}>
                                L-1 Approver (CFO & Team)
                            </option>

                            <option value="l2_approver"
                                {{ collect(old('roles'))->contains('l2_approver') ? 'selected' : '' }}>
                                L-2 Approver (CS & Team)
                            </option>

                            <option value="management"
                                {{ collect(old('roles'))->contains('management') ? 'selected' : '' }}>
                                Management
                            </option>
                        </select>
                    </div>
                </div>

                <hr>

                {{-- Department  --}}
                <div class="row my-4" id="department-row" style="display: none;">
                    <div class="col-md-3">
                        <label>Department <span class="required">*</span></label>
                        <span class="helper-text">Enter department name if Proposer is selected</span>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="department" class="form-control" placeholder="Enter the Department Name"
                            value="{{ old('department') }}">
                    </div>
                </div>

                {{-- Status --}}
                <div class="row my-4">
                    <div class="col-md-3">
                        <label>Status <span class="required">*</span></label>
                        <span class="helper-text">Choose the applicable status of the role</span>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch big-switch">
                            <input type="hidden" name="status" value="0">
                            <input class="form-check-input" type="checkbox" name="status" value="1"
                                {{ old('status', 1) ? 'checked' : '' }}>
                            <label class="form-check-label m-2">Active</label>
                        </div>
                    </div>
                </div>
                <hr>

                {{-- Buttons --}}
                <div class="row mb-4 mt-2">
                    {{-- <div class="col-md-9  text-start"> --}}
                        <div class="col-12 col-md-9 d-flex flex-column flex-md-row justify-content-center justify-content-md-start gap-2">
                        <button type="submit" class="btn btn-primary">Create</button>
                        <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('.form-select').selectpicker({
                noneSelectedText: 'Select Role'
            });

            function toggleDepartment() {
                let selectedRoles = $('select[name="roles[]"]').val() || [];
                if (selectedRoles.includes('proposer')) {
                    $('#department-row').show();
                } else {
                    $('#department-row').hide();
                    $('#department-row input').val('');
                }
            }

            toggleDepartment();
            $('select[name="roles[]"]').on('changed.bs.select', toggleDepartment);
        });

   // ---  Auto-fill name and mobile based on email ---
        $('input[name="email"]').on('blur', function() {
            let email = $(this).val().trim();

            if (email) {
                $.ajax({
                    url: "{{ route('users.checkEmail') }}",
                    method: 'GET',
                    headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                    data: {
                        email: email
                    },
                    success: function(response) {
                        if (response.exists) {
                            $('input[name="name"]').val(response.name);
                            $('input[name="mob_no"]').val(response.mob_no);
                        } else {
                            $('input[name="name"]').val('');
                            $('input[name="mob_no"]').val('');
                        }
                    }
                });
            }
        });
    </script>
@endpush
