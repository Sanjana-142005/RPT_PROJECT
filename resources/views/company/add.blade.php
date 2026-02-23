 <link href="{{ asset('assets/css/createcompany.css') }}" rel="stylesheet" />

 @extends('layouts.app')

 @section('title', $title)
 
 @section('content')
     <div class="create-company-container">
         <div class="create-company-container">
             <div class="company-header">
                 <div class="header-left">
          <a href="{{ url()->previous() }}">
          <i class="bi bi-chevron-compact-left" style="font-size:24px;"></i>
           </a>

                     <div class="header-text">
                         <div class="company-type">
                             <h5>{{$title}}</h5>
                         </div>

                         <div class="header-breadcrumb">
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('company.index') }}">Companies List</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Company Details</li>
                     </ol>
                    </nav>

                    </div>
                     </div>
                 </div>
             </div>
         </div>

         <div class="container company-body m-2">
             <form id="add-company-request" action="{{ route('company.store') }}" method="POST">
                 @csrf
                 <div class="row my-4 mt-2">
                     <div class="col-md-3">
                         <label>
                             Group Name <span class="required">*</span>
                         </label>
                         <span class="helper-text">
                             Name of the group to which a company relates
                         </span>
                     </div>
                     <div class="col-md-6">
                         <input type="text" name="group_name" class="form-control" placeholder="Enter the Group Name">
                     </div>
                 </div>
                 <hr>
                 <div class="row  my-4">
                     <div class="col-md-3">
                         <label>
                             Company Name <span class="required">*</span>
                         </label>
                         <span class="helper-text">
                             Legal name of the company
                         </span>
                     </div>
                     <div class="col-md-6">
                         <input type="text" name="company_name" class="form-control" placeholder="Enter the Company Name">
                     </div>
                 </div>
                 <hr>
                 <div class="row my-4">
                     <div class="col-md-3">
                         <label>
                             Corporate Identification Number (CIN)
                             <span class="required">*</span>
                         </label>
                         <span class="helper-text">
                             Unique identification number assigned to the company
                         </span>
                     </div>
                     <div class="col-md-6">
                         <input type="text"  name="corporate_id_number" class="form-control" placeholder="Enter CIN">
                     </div>
                 </div>
                 <hr>
                 <div class="row my-4">
                     <div class="col-md-3">
                         <label>
                             Company Listed <span class="required">*</span>
                         </label>
                         <span class="helper-text">
                             Indicates whether the company is listed on stock exchanges
                         </span>
                     </div>
                     <div class="col-md-6">
                         <select class="form-select" name="is_listed">
                             <option value="">Select option</option>
                             <option>Listed</option>
                             <option>Unlisted</option>
                         </select>
                     </div>
                 </div>
                 <hr>
                 <div class="row my-4">
                     <div class="col-md-3">
                         <label>
                             Constitution Type <span class="required">*</span>
                         </label>
                         <span class="helper-text">
                             Classification of the company
                         </span>
                     </div>
                     <div class="col-md-6">
                         <select class="form-select" name="constitution_type">
                             <option value="">Select option</option>
                             <option>Public</option>
                             <option>Private</option>
                         </select>
                     </div>
                 </div>
                 <hr>
                 <div class="row my-4">
                     <div class="col-md-3">
                         <label>
                             Financial Year Ending <span class="required">*</span>
                         </label>
                        <span class="helper-text">
                             The finacial year-end date for the company
                         </span>
                     </div>
                     <div class="col-md-6">
                         <select class="form-select" name="financial_year_end">
                             <option value="">Select option</option>
                             <option>31st March</option>
                             <option>31st December</option>
                         </select>
                     </div>
                 </div>
                 <hr>
                <div class="row my-4">
                    <div class="col-md-3">
                        <label>Status</label><span class="helper-text">
                             Shows if the company is currently active or inactive
                         </span>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch big-switch">
                            <input type="hidden" name="status" value="0">
                            <input class="form-check-input" type="checkbox" name="status" value="1" />
                            <label class="form-check-label m-2">Active</label>
                        </div>
                    </div>
                </div>
                 <hr>

                 <div class="row my-4">
                     <div class="col-md-3">
                         <label>
                             Consolidation Applicable <span class="required">*</span>
                         </label>
                         <span class="helper-text">
                             Specifies if the company having subsidiaries or associates,etc...
                         </span>
                     </div>
                     <div class="col-md-6">
                         <select class="form-select" name="consolidation_applicability">
                             <option value="">Select option</option>
                             <option>Yes</option>
                             <option>No</option>
                         </select>
                     </div>
                 </div>
                 <hr>
                 <div class="row  mt-4">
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