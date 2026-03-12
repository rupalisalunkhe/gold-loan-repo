<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trusted Gold Key Finance - Login</title>
    <link rel="icon" href="{{ asset('images/favicon1.png') }}" type="image/x-icon">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ config('app.url') }}public/images/favicon1.png">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }

        /* ===== Background Wrapper ===== */
        .bg-wrapper {
            position: relative;
            height: 100%;
            width: 100%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ===== Background Image with Blur ===== */
        .bg-wrapper::before {
            content: "";
            position: absolute;
            inset: 0;

            background:
                linear-gradient(
                    rgba(0, 0, 0, 0.45),
                    rgba(0, 0, 0, 0.65)
                ),
                url("{{ config('app.url') }}public/images/login_page_bg.png")
                no-repeat center center;

            background-size: cover;
            filter: blur(2px);   /* ✅ BLUR HERE */
            transform: scale(1.1); /* avoid blur edges */
            z-index: 1;
        }

        /* ===== Login Card ===== */
        .login-container {
            position: relative;
            z-index: 2;

            background: #ffffff;
            border-radius: 20px;
            padding: 30px 35px;
            width: 400px;
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.35);
        }

        .logo {
            width: 70px;
            height: 70px;
            background: #b2792b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .logo i {
            font-size: 36px;
            color: #fff;
        }

        .welcome-text {
            text-align: center;
            font-size: 30px;
            font-weight: 600;
            color: #654321;
            margin-bottom: 35px;
        }

        .form-label {
            color: #654321;
            font-weight: 400;
        }

        .form-control {
            background: #f8f8f8;
            border: 1px solid #ddd;
            border-radius: 12px;
            height: 40px;
            padding: 0 18px;
            font-size: 16px;
        }

        .form-control:focus {
            border-color: #b2792b;
            box-shadow: 0 0 0 3px rgba(255, 140, 66, 0.25);
            background: #fff;
        }

        .btn-login {
            background: #b2792b;
            border: none;
            border-radius: 30px;
            height: 45px;
            font-size: 18px;
            font-weight: 600;
            color: white;
            width: 100%;
            margin-top: 0px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #b2792b;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 140, 66, 0.4);
        }

        .footer-text {
            text-align: center;
            margin-top: 25px;
            color: #777;
            font-size: 14px;
        }
        .logo-img {
            display: flex;
            justify-content: center;   /* horizontal center */
            align-items: center;       /* vertical center */
            margin: 0 auto 25px;
        }

        .logo-img img {
            max-width: 195px;          /* control logo size */
            height: 70px;
            object-fit: contain;
        }

    </style>
</head>

<body>

<div class="bg-wrapper">

    <div class="login-container">

        <div class="logo-img">
            <img src="{{ config('app.url') }}public/images/logo1.png"  >
        </div>
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-2">
                <label class="form-label">Username / Email</label>
                <input type="email" name="email" class="form-control" required autofocus>
            </div>

            <div class="mb-2">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="d-flex justify-content-between mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember">
                    <label class="form-check-label">Remember Me</label>
                </div>

                <!-- <a href="{{ route('password.request') }}" class="text-warning small text-decoration-none">
                    Forgot Password?
                </a> -->
            </div>

            <button class="btn btn-login">LOGIN</button>
        </form>

        <div class="footer-text">
            © {{ date('Y') }} Trusted Gold Key Finance
        </div>

    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
</body>
</html>
