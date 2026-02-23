<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <link href="{{ asset('assets/css/login.css') }}" rel="stylesheet">
</head>

<body>


    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="login-wrapper">
            <div class="card login-card shadow">

                <div class="text-center mb-4">
                    <div class="login-icon">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <h4 class="mt-3">Login</h4>
                    <p class="text-muted small">Sign in to continue</p>
                </div>

                @if (session('success'))
                    <div style="color: green; margin:2% ; text-align:center">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div style="color: red; margin:2% ; text-align:center">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" id="login-request">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label"><i class="bi bi-envelope"></i> Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter your email">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label"><i class="bi bi-lock"></i> Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter your password">
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-login">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
    {!! JsValidator::formRequest(App\Http\Requests\LoginRequest::class, '#login-request') !!}
</body>

</html>
