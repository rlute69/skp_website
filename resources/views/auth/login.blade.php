<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SKP Website</title>

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">

    <!-- Custom -->
    <style>
        body {
            background: linear-gradient(to bottom right, #e0f2f1, #ffffff);
            min-height: 100vh;
        }
        .login-box {
            width: 380px;
            margin: 7% auto;
        }
        .login-card-body {
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(0,0,0,0.1);
            padding: 2rem;
        }
        .login-logo img {
            max-width: 240px;
            margin-bottom: 15px;
        }
        .btn-skp {
            background-color: #009688;
            color: #fff;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-skp:hover {
            background-color: #00796B;
            color: #fff;
        }
    </style>
</head>

<body class="hold-transition login-page">
<div class="login-box">
    <div class="text-center mb-3 login-logo">
        <img src="{{ asset('images/Logo Full.png') }}" alt="Logo SKP">
    </div>

    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Silakan masuk untuk melanjutkan</p>

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-skp btn-block">Masuk</button>
                    </div>
                </div>
            </form>

            <p class="mt-3 mb-0 text-center">
                <small>© {{ date('Y') }} SKP Website</small>
            </p>
        </div>
    </div>
</div>

<!-- AdminLTE JS -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>
</body>
</html>
