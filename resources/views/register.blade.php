<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - FitWeb</title>

  @vite('resources/css/register.css')
</head>
<body>
  <div class="container">
    <div class="left-side">
      <img src="{{ asset('images/fitness-bg.jpg') }}" alt="Fitness" class="bg-image">
    </div>

    <div class="right-side">
      <div class="form-box">
        <div class="form-header">
          <button class="btn active">Sign Up</button>
          <a href="{{ url('/login') }}"><button class="btn">Sign In</button></a>
        </div>

        <form action="{{ route('register.post') }}" method="POST">
          @csrf
          <h2>Buat Akun Baru</h2>

          <input type="text" name="name" placeholder="Nama Lengkap" required>
          <input type="email" name="email" placeholder="Email" required>
          <input type="password" name="password" placeholder="Password" required>
          <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>

          <button type="submit" class="submit-btn">Daftar</button>

          <div class="social-login">
            <p>Atau daftar dengan</p>
            <div class="social-buttons">
              <button class="google">Google</button>
              <button class="facebook">Facebook</button>
            </div>
          </div>

          <p class="switch-text">
            Sudah punya akun?
            <a href="{{ url('/login') }}" class="switch-link">Masuk Sekarang</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
