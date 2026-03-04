<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Track Record</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f5f5f9;
            font-family: 'Inter', sans-serif;
            margin: 0;
        }

        .register-wrapper {
            min-height: 100svh; /* fix mobile viewport issue */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 15px;
        }

        .register-card {
            width: 100%;
            max-width: 600px;
            padding: 50px 45px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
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
            font-size: 14px;
        }

        label {
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .form-control,
        .form-select {
            height: 50px;
            border-radius: 10px;
            font-size: 15px;
            border: 1px solid #d9dee3;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #696cff;
            box-shadow: 0 0 0 3px rgba(105,108,255,0.15);
        }

        .btn-register {
            height: 50px;
            border-radius: 10px;
            background: linear-gradient(90deg, #696cff, #5f61e6);
            border: none;
            font-weight: 600;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn-register:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(105,108,255,0.3);
        }

        .link-primary {
            color: #696cff;
            text-decoration: none;
            font-weight: 500;
        }

        .link-primary:hover {
            text-decoration: underline;
        }

        /* ===== RESPONSIVE ===== */

        @media (max-width: 768px) {
            .register-card {
                padding: 35px 25px;
            }

            h2 {
                font-size: 20px;
            }

            .brand-logo {
                font-size: 22px;
            }

            .form-control,
            .form-select,
            .btn-register {
                height: 45px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 25px 18px;
                border-radius: 12px;
            }

            .register-wrapper {
                align-items: flex-start;
                padding-top: 40px;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid register-wrapper d-flex justify-content-center">

    <div class="register-card">

        <div class="text-center mb-4">
            <div class="brand-logo mb-3">
                <i class="bi bi-box-seam"></i> TrackRecord
            </div>

            <h2>Create an Account</h2>
            <p class="text-muted">
                Fill in the form below to get started
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
            </div>

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter username" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter email address" required>
            </div>

            <div class="mb-3">
                <label>Phone Number</label>
                <input type="text" name="telepon" class="form-control" placeholder="Enter phone number" required>
            </div>

            <div class="mb-3">
                <label>Company</label>
                <select name="company_id" class="form-select" required>
                    <option value="">Select Company</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}">
                            {{ $company->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <div class="position-relative">
                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control pe-5"
                           required>

                    <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
                       id="eyeIcon"
                       style="cursor:pointer;"
                       onclick="togglePassword('password','eyeIcon')"></i>
                </div>
            </div>

            <div class="mb-4">
                <label>Confirm Password</label>
                <div class="position-relative">
                    <input type="password"
                           name="password_confirmation"
                           id="confirmPassword"
                           class="form-control pe-5"
                           required>

                    <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
                       id="eyeIcon2"
                       style="cursor:pointer;"
                       onclick="togglePassword('confirmPassword','eyeIcon2')"></i>
                </div>
            </div>

            <div class="d-grid mb-4">
                <button type="submit" class="btn btn-register text-white">
                    Register
                </button>
            </div>

            <div class="text-center">
                <span>Already have an account?</span>
                <a href="{{ route('login') }}" class="link-primary">Login here</a>
            </div>

        </form>

    </div>

</div>

<script>
function togglePassword(inputId, iconId) {
    let input = document.getElementById(inputId);
    let icon = document.getElementById(iconId);

    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("bi-eye", "bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.replace("bi-eye-slash", "bi-eye");
    }
}
</script>

</body>
</html>