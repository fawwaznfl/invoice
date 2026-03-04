<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Track Record</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f5f5f9;
            font-family: 'Inter', sans-serif;
        }

        .login-wrapper {
            min-height: 100vh;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 520px;
            padding: 50px 45px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            margin: auto;
        }

        .brand-logo {
            font-size: 28px;
            font-weight: 700;
            color: #696cff;
        }

        h2 {
            font-weight: 700;
            margin-bottom: 8px;
            font-size: 24px;
        }

        .text-muted {
            font-size: 15px;
        }

        label {
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .form-control {
            height: 50px;
            border-radius: 10px;
            font-size: 15px;
            border: 1px solid #d9dee3;
        }

        .form-control:focus {
            border-color: #696cff;
            box-shadow: 0 0 0 3px rgba(105, 108, 255, 0.15);
        }

        .btn-login {
            height: 50px;
            border-radius: 10px;
            background: linear-gradient(90deg, #696cff, #5f61e6);
            border: none;
            font-weight: 600;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn-login:hover {
            opacity: 0.95;
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(105,108,255,0.3);
        }

        .link-primary {
            color: #696cff;
            font-weight: 500;
            text-decoration: none;
        }

        .link-primary:hover {
            text-decoration: underline;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 30px 0;
            font-size: 14px;
            color: #6c757d;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e0e0e0;
        }

        .divider:not(:empty)::before {
            margin-right: .75em;
        }

        .divider:not(:empty)::after {
            margin-left: .75em;
        }

        .social-icons i {
            font-size: 20px;
            margin: 0 10px;
            cursor: pointer;
            color: #6c757d;
            transition: 0.3s;
        }

        .social-icons i:hover {
            color: #696cff;
            transform: scale(1.2);
        }

        /* =========================
        RESPONSIVE SECTION
        ========================= */

        @media (max-width: 768px) {
            .login-card {
                padding: 35px 25px;
            }

            h2 {
                font-size: 20px;
            }

            .brand-logo {
                font-size: 22px;
            }

            .form-control {
                height: 45px;
                font-size: 14px;
            }

            .btn-login {
                height: 45px;
                font-size: 15px;
            }

            .d-flex.justify-content-between {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 10px;
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 25px 18px;
                border-radius: 12px;
            }

            .social-icons i {
                margin: 0 8px;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid d-flex align-items-center justify-content-center login-wrapper">

    <div class="login-card">

        <div class="text-center mb-4">
            <div class="brand-logo mb-3">
                <i class="bi bi-box-seam"></i> TrackRecord
            </div>

            <h2>Welcome to TrackRecord! </h2>
            <p class="text-muted">
                Please sign-in to your account and start the adventure
            </p>
        </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            {{ $errors->first() }}
        </div>
    @endif

        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <div class="mb-4">
                <label>Email</label>
                <input type="text"
                       name="login"
                       class="form-control"
                       placeholder="Enter your email"
                       required>
            </div>

            <div class="mb-4">
            <label>Password</label>

            <div class="position-relative">
                <input type="password"
                    name="password"
                    id="password"
                    class="form-control pe-5"
                    placeholder="Enter your password"
                    required>

                <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
                id="eyeIcon"
                style="cursor:pointer;"
                onclick="togglePassword()"></i>
            </div>
        </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">
                        Remember Me
                    </label>
                </div>
                <a href="#" class="link-primary">Forgot Password?</a>
            </div>

            <div class="d-grid mb-4">
                <button type="submit" class="btn btn-login text-white">
                    Login
                </button>
            </div>

            <div class="text-center mb-3">
                <span>New on our platform?</span>
                <a href="/register" class="link-primary">Create an account</a>
            </div>

        </form>

    </div>

</div>

<script>
    function togglePassword() {
        let password = document.getElementById("password");
        let icon = document.getElementById("eyeIcon");

        if (password.type === "password") {
            password.type = "text";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        } else {
            password.type = "password";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: "{{ session('success') }}",
        confirmButtonColor: '#696cff'
    });
});
</script>
@endif

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('logout_success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Logout Berhasil',
        text: '{{ session('logout_success') }}',
        confirmButtonColor: '#696cff'
    });
</script>
@endif

</body>
</html>