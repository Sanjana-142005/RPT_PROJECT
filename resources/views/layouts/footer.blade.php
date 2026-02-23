 <!-- jQuery first -->
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script src="https://cdn.tailwindcss.com"></script>

 <!-- Then Bootstrap JS -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

 <!-- Then Bootstrap Select JS -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>

 <!-- Bootstrap Select CSS -->
 <link rel="stylesheet"
     href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
 {{-- 
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script> --}}

 <script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>

 {!! JsValidator::formRequest(App\Http\Requests\AddCompanyRequest::class, '#add-company-request') !!}
 {!! JsValidator::formRequest(App\Http\Requests\AddAdminRequest::class, '#add-user-request') !!}
 {!! JsValidator::formRequest(App\Http\Requests\EditAdminRequest::class, '#editUserForm') !!}
 {!! JsValidator::formRequest(App\Http\Requests\EditCompanyRequest::class, '#editCompanyForm') !!}
 {!! JsValidator::formRequest(App\Http\Requests\AddUserRequest::class, '#Add-User-Form') !!}
 {!! JsValidator::formRequest(App\Http\Requests\EditUserRequest::class, '#Edit-User-Form') !!}
 {!! JsValidator::formRequest(App\Http\Requests\UserImportRequest::class, '#import-form') !!}
 {!! JsValidator::formRequest(App\Http\Requests\SelectRoleRequest::class, '#form-select') !!}
