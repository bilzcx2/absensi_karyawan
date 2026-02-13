<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#198754">

    <title>E-Presensi Geolocation</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <!-- Custom Style -->
    <style>
        body {
            background: linear-gradient(135deg, #198754, #0f5132);
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 15px 40px rgba(0,0,0,.2);
            animation: fadeIn 0.8s ease-in-out;
        }

        .login-logo {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 15px;
            display: block;
            box-shadow: 0 8px 20px rgba(0,0,0,.2);
        }

        .login-title {
            text-align: center;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .login-subtitle {
            text-align: center;
            color: #6c757d;
            margin-bottom: 25px;
        }

        .form-control {
            border-radius: 12px;
            height: 50px;
        }

        .btn-login {
            border-radius: 14px;
            height: 50px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(25,135,84,.4);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<div class="container vh-100 d-flex align-items-center justify-content-center">
    <div class="col-md-4 col-sm-10">
        <div class="login-card">

            <img src="{{ asset('assets/img/login/ppnabil.jpeg') }}" class="login-logo" alt="Logo">

            <h2 class="login-title">E-Absensi</h2>
            <p class="login-subtitle">Silakan login untuk melanjutkan</p>

                @php
                $messagewarning = Session::get('warning');
                @endphp
                @if (Session::get('warning'))
                <div class="alert alert-outline-warning">
                    {{ $messagewarning }}
                </div>
                @endif

            <form action="/proseslogin" method="POST">
                @csrf
                
                <div class="form-group mb-3">
                    <input type="text" name="nik" class="form-control" placeholder="NIK" required>
                </div>

                <div class="form-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>

                <div class="text-end mb-3">
                    <a href="#" class="text-muted">Lupa password?</a>
                </div>

                <button type="submit" class="btn btn-success btn-login w-100">
                    Login
                </button>

            </form>
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/lib/bootstrap.min.js') }}"></script>
</body>
</html>
