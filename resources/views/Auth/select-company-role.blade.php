<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Company & Role</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f7f4fb, #ffffff);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        .card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            background: #fff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(94, 46, 145, 0.15);
        }

        .card-header {
            background: linear-gradient(135deg, #5e2e91, #7a4cc1);
            color: #fff;
            text-align: center;
            padding: 1.5rem;
        }

        .card-header h4 {
            margin: 0;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .card-body {
            padding: 2rem;
        }

        .form-label {
            color: #5e2e91;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .form-select {
            border-radius: 12px;
            padding: 10px 14px;
            transition: all 0.2s ease;
        }

        .form-select:focus {
            border-color: #5e2e91;
            box-shadow: 0 0 0 0.25rem rgba(94, 46, 145, .25);
        }

        .btn-purple {
            background: linear-gradient(135deg, #5e2e91, #7a4cc1);
            color: #fff;
            border-radius: 12px;
            padding: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-purple:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(94, 46, 145, 0.35);
            color: #fff;
        }

        .help-block {
            color: red;
        }
    </style>
</head>

<body>

    <div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
        <div class="card shadow mx-auto" style="max-width: 500px; width:100%;">

            <div class="card-header">
                <h4>Select Company & Role</h4>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('set.company.role') }}" id="form-select">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label">Company</label>
                        <select class="form-select shadow-sm" name="company_id" id="company">
                            <option value="">Select Company</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company['company_id'] }}">
                                    {{ $company['company_name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Role</label>
                        <select class="form-select shadow-sm" name="role" id="role">
                            <option value="">Select Role</option>
                        </select>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-purple">
                            Continue
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {

            function loadRoles(companyId, autoSelectRole = true) {
                if (!companyId) {
                    $('#role').html('<option value="">Select Role</option>');
                    return;
                }

                $.ajax({
                    url: `/companies/${companyId}/roles`,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        if (data.roles && data.roles.length > 0) {
                            let options = '<option value="">Select Role</option>';
                            data.roles.forEach(role => {
                                const display = role.replace(/_/g, ' ').replace(/\b\w/g, l => l
                                    .toUpperCase());
                                options += `<option value="${role}">${display}</option>`;
                            });
                            $('#role').html(options);

                            // Auto-select role if only one or explicitly requested
                            if (autoSelectRole && data.roles.length === 1) {
                                $('#role').val(data.roles[0]);
                            }
                        } else {
                            $('#role').html('<option value="">No roles available</option>');
                        }
                    },
                    error: function() {
                        $('#role').html('<option value="">Error loading roles</option>');
                    }
                });
            }

            // Listen for user changing company
            $('#company').on('change', function() {
                const companyId = $(this).val();
                loadRoles(companyId);
            });

            // always select default company
            @if (!is_null($defaultCompanyId))
                const defaultCompanyId = {{ $defaultCompanyId }};
                $('#company').val(defaultCompanyId);
                loadRoles(defaultCompanyId, true);
            @endif

        });
    </script>

</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
{!! JsValidator::formRequest(App\Http\Requests\SelectRoleRequest::class, '#form-select') !!}

</html>
