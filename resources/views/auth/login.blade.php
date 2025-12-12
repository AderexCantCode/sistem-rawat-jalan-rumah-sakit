<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Rawat Jalan RS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        html, body {
            font-family: 'Poppins', Arial, sans-serif;
            background: linear-gradient(135deg, #eafaf1, #f3f7fb);
            min-height: 100vh;
        }
        .login-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 40px rgba(39, 174, 96, 0.12);
            background: #fff;
            padding: 2.4rem 2rem 2rem;
        }
        .brand-icon {
            font-size: 2.4rem;
            color: #27ae60;
            margin-bottom: 0.5rem;
        }
        .brand-subtitle {
            font-size: 0.95rem;
            color: #6b7280;
        }
        .form-control {
            border-radius: 8px;
            font-size: 0.95rem;
        }
        .form-control:focus {
            border-color: #27ae60;
            box-shadow: 0 0 0 0.12rem rgba(39,174,96,.10);
        }
        .btn-primary {
            background: #27ae60;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            letter-spacing: 0.4px;
        }
        .btn-primary:hover {
            background: #219150;
        }
        .form-label {
            font-weight: 500;
        }
        .input-group-text {
            background: #eafaf1;
            border: none;
        }
        .login-footer {
            font-size: 0.8rem;
            color: #9ca3af;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-5">
                <div class="text-center mb-4">
                    <span class="brand-icon"><i class="fas fa-hospital"></i></span>
                    <h2 class="fw-bold mb-1">Sistem Rawat Jalan RS</h2>
                    <p class="brand-subtitle mb-0">Silakan masuk untuk melanjutkan</p>
                </div>
                <div class="login-card">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="admin@example.com">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" id="password" class="form-control" required placeholder="Password">
                            </div>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2">Masuk <i class="fas fa-sign-in-alt ms-1"></i></button>
                    </form>
                </div>
                <div class="text-center mt-3 login-footer">
                    &copy; {{ date('Y') }} Sistem Rawat Jalan RS
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

