<link href="{{ asset('assets/css/createcompany.css') }}" rel="stylesheet" />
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
                        {{-- <span class="text-muted">User List</span>
                    <i class="bi bi-chevron-compact-right"></i>
                    <span class="title">User Details</span> --}}
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">User List</a></li>
                                <li class="breadcrumb-item active" aria-current="page">User Details</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        @if (session('success'))
            <div style="color: green; margin:2%">
                {{ session('success') }}
            </div>
        @endif

        {{-- @if (session('error'))
    <div style="color: red;">
        {{ session('error') }}
    </div>
@endif --}}

        {{-- @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif --}}
        <div class="container company-body m-2">
            <form action="{{ route('admin.store') }}" method="POST" id="add-user-request">
                @csrf

                <div class="row my-4 mt-2">
                    <div class="col-md-3">
                        <label>
                             Name <span class="required">*</span>
                        </label>
                        <span class="helper-text">
                            250 alphanumeric character
                        </span>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control" placeholder="Enter the Admin Name">
                    </div>
                </div>
                <hr>
                <div class="row my-4">
                    <div class="col-md-3">
                        <label>
                             Mobile Number<span class="required">*</span>
                        </label>
                        <span class="helper-text">
                            10-digit numeric value
                        </span>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="mob_no" class="form-control" placeholder="Enter the Admin Mobile No">
                    </div>
                </div>
                <hr>
                <div class="row my-4">
                    <div class="col-md-3">
                        <label>
                             Email
                            <span class="required">*</span>
                        </label>
                        <span class="helper-text">
                            Max. 50 alphanumeric character with special character
                        </span>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control" placeholder="Enter Email Address">
                    </div>
                </div>
                <hr>
                <div class="row my-4">
                    <div class="col-md-3">
                        <label>
                            Company <span class="required">*</span>
                        </label>
                        <span class="helper-text">
                            Select the company where this user belongs to
                        </span>
                    </div>
                    <div class="col-md-6">
                        <select class="form-select" name="company_id">
                            <option value="">Select Company</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}">
                                    {{ $company->company_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <hr>

                <div class="row my-4">
                    <div class="col-md-3">
                        <label>Status</label><span class="helper-text">
                            Shows if the user is currently active or inactive
                        </span>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch big-switch">
                            <input type="hidden" name="status" value="0">
                            <input class="form-check-input" type="checkbox" name="status" value="1">
                            <label class="form-check-label m-2">Active</label>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row mt-4">
                    <div class="col-12 col-md-9 d-flex flex-column flex-md-row justify-content-center justify-content-md-start gap-2">
                        <button type="submit" class="btn btn-primary">
                            Save
                        </button>

                        <button type="reset" class="btn btn-outline-secondary">
                            Clear
                        </button>
                    </div>
                </div>
        </div>
        </form>
    </div>
@endsection
@push('script')
@endpush
