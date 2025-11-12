<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | FitZone</title>
    @vite('resources/css/login.css')
</head>
<body>
<div class="container">
    <div class="left">
        <img src="{{ asset('images/fitness-bg.jpg') }}" alt="Fitness Background">
    </div>

    <div class="right">
        <div class="form-box">
            <div class="toggle">
                <button class="active">Sign In</button>
                <button onclick="window.location.href='{{ route('register') }}'">Sign Up</button>
            </div>

            <h2>Welcome Back!</h2>
            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="login-btn">Login</button>
            </form>

            <div class="social-login">
                <button class="google">Login dengan Google</button>
                <button class="facebook">Login dengan Facebook</button>
            </div>

            <p class="signup-text">
                Belum punya akun?
                <a href="{{ route('register') }}">Buat akun</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>
