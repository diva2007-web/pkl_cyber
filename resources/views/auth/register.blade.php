<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    body {
      min-height: 100vh;
      margin: 0;
      background: linear-gradient(135deg, #ff7a00, #1a1a1a);
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
    }

    body::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.45);
    }

    .register-card {
      position: relative;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      backdrop-filter: blur(12px);
      padding: 30px;
      color: #fff;
      width: 100%;
      max-width: 420px;
      z-index: 10;
      border: 1px solid rgba(255,255,255,0.2);
    }

    .btn-register {
      background: linear-gradient(45deg, #ff8c00, #ff5500);
      border: none;
      border-radius: 12px;
      padding: 12px 0;
      font-weight: 600;
      color: #fff;
      font-size: 1.1rem;
      transition: all 0.3s ease-in-out;
    }

    .btn-register:hover {
      transform: translateY(-2px) scale(1.02);
      box-shadow: 0 6px 20px rgba(255, 102, 0, 0.5);
    }

    .form-control {
      background: rgba(255,255,255,0.2);
      border: none;
      border-radius: 10px;
      color: #fff;
    }

    .form-control::placeholder {
      color: #eee;
    }

    .input-group-text {
      background: rgba(255,255,255,0.15) !important;
      border: none;
      color: #ffae6a !important;
    }

    label {
      color: #ffd5a3;
    }

    a.text-info {
      color: #ff8c00 !important;
    }
</style>

</head>
<body>

  <div class="register-card">
    <h3 class="text-center fw-bold">{{ __('Register') }}</h3>

    <form method="POST" action="{{ route('register') }}">
      @csrf

      <!-- Name -->
      <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <div class="input-group">
          <span class="input-group-text bg-transparent text-white"><i class="bi bi-person-fill"></i></span>
          <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required>
        </div>
      </div>

      <!-- Email -->
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <div class="input-group">
          <span class="input-group-text bg-transparent text-white"><i class="bi bi-envelope-fill"></i></span>
          <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>
        </div>
      </div>

      <!-- Password -->
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
          <span class="input-group-text bg-transparent text-white"><i class="bi bi-lock-fill"></i></span>
          <input id="password" type="password" class="form-control" name="password" required>
        </div>
      </div>

      <!-- Confirm Password -->
      <div class="mb-4">
        <label for="password-confirm" class="form-label">Confirm Password</label>
        <div class="input-group">
          <span class="input-group-text bg-transparent text-white"><i class="bi bi-check-circle-fill"></i></span>
          <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
        </div>
      </div>

      <!-- Submit -->
      <div class="d-grid mb-3">
        <button type="submit" class="btn btn-register">Register</button>
      </div>

      <!-- Link ke Login -->
      <div class="text-center">
        <p class="mb-0">
          {{ __("Already have an account?") }}
          <a href="{{ route('login.form') }}" class="text-info fw-bold">Login</a>
        </p>
      </div>
    </form>
  </div>

</body>
</html>
