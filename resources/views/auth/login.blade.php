<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SKANEGU | Login</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
    <style>
        body {
            background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(to right, #9c27b0, #6a1b9a);
            color: white;
            padding: 40px 20px;
            border: none;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #e1bee7;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25 margin-rgba(156, 39, 176, 0.25);
            border-color: #9c27b0;
        }

        .btn-login {
            background: #9c27b0;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
        }

        .btn-login:hover {
            background: #7b1fa2;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(106, 27, 154, 0.3);
            color: white;
        }

        .back-link {
            text-decoration: none;
            color: #9c27b0;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .back-link:hover {
            color: #6a1b9a;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card shadow-lg">
                    <div class="card-header login-header text-center">
                        <h3 class="fw-bold mb-0">SKANEGU</h3>
                        <p class="small opacity-75 mb-0">Portal Manajemen Sekolah</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <h4 class="text-center mb-4 fw-bold" style="color: #4a148c;">Silahkan Login</h4>

                        <form action="{{ route('authentication') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan username" value="{{ old('username') }}" required autofocus>
                                @error('username')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-secondary">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>

                            <button class="btn btn-login w-100 mb-3" type="submit">
                                Masuk ke Panel
                            </button>

                            <div class="text-center">
                                <a href="/" class="back-link">
                                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
                <p class="text-center mt-4 text-muted small">
                    &copy; {{ date('Y') }} SKANEGU Dev Team
                </p>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.min.js') }}"></script>
</body>

</html>
