<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bengkel App</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --maroon: #4a0000;
            --maroon-dark: #300000;
            --white: #ffffff;
        }
        body {
            background-color: #f4f7f6;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', -apple-system, sans-serif;
            margin: 0;
            overflow: hidden;
        }
        .login-container {
            display: flex;
            width: 900px;
            height: 550px;
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .login-sidebar {
            flex: 1;
            background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%);
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }
        .login-form-section {
            flex: 1.2;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .brand-logo {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.1);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin-bottom: 20px;
            backdrop-filter: blur(10px);
        }
        .btn-login {
            background-color: var(--maroon);
            color: var(--white);
            font-weight: 600;
            padding: 12px;
            border-radius: 12px;
            width: 100%;
            margin-top: 20px;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background-color: var(--maroon-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 0, 0, 0.3);
            color: white;
        }
        .form-control {
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            background-color: #f9f9f9;
        }
        .form-control:focus {
            border-color: var(--maroon);
            box-shadow: 0 0 0 4px rgba(74, 0, 0, 0.1);
            background-color: white;
        }
        .password-field {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #999;
            transition: color 0.3s;
        }
        .password-toggle:hover {
            color: var(--maroon);
        }
        @media (max-width: 992px) {
            .login-container {
                width: 95%;
                height: auto;
            }
            .login-sidebar {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-sidebar">
            <div class="brand-logo">
                <i class="fas fa-wrench"></i>
            </div>
            <h2 class="fw-bold mb-3">Bengkel App</h2>
            <p class="opacity-75">Solusi cerdas manajemen bengkel modern untuk efisiensi bisnis Anda.</p>
        </div>
        <div class="login-form-section">
            <div class="mb-4">
                <h3 class="fw-bold text-dark">Selamat Datang</h3>
                <p class="text-muted">Silakan masuk ke akun Anda</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger border-0 small rounded-3 mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">EMAIL</label>
                    <input type="email" name="email" class="form-control" placeholder="admin@bengkel.com" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-4">
                    <div class="d-flex justify-content-between">
                        <label class="form-label small fw-bold text-muted">PASSWORD</label>
                    </div>
                    <div class="password-field">
                        <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                        <span class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                <div class="mb-4 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label small text-muted" for="remember">Ingat perangkat ini</label>
                </div>
                <button type="submit" class="btn btn-login">MASUK SEKARANG</button>
            </form>
            
            <div class="mt-5 text-center">
                <p class="small text-muted mb-0">Bengkel Management System &copy; 2026</p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>