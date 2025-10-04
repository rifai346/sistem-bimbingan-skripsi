<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Sistem Bimbingan Skripsi</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../template/dist/assets/css/bootstrap.css">
  <link rel="stylesheet" href="../template/dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">

  <style>
    body {
      font-family: 'Nunito', sans-serif;
      background: linear-gradient(135deg, #5a8dee 40%, #c7d2fe 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-wrapper {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      max-width: 950px;
      width: 100%;
      display: flex;
      flex-wrap: wrap;
    }

    .login-left {
      flex: 1 1 45%;
      padding: 3rem 2rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .login-left .auth-logo img {
      width: 80px;
      margin-bottom: 1.2rem;
    }

    .login-left h1 {
      font-weight: 800;
      color: #1e293b;
    }

    .login-left p {
      color: #64748b;
      margin-bottom: 2rem;
    }

    .form-control {
      border-radius: 12px;
      padding: 0.9rem 1rem;
      border: 1px solid #cbd5e1;
    }

    .form-control:focus {
      border-color: #5a8dee;
      box-shadow: 0 0 0 0.2rem rgba(90, 141, 238, 0.25);
    }

    .btn-primary {
      background-color: #5a8dee;
      border: none;
      border-radius: 12px;
      padding: 0.9rem;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #4b7bd8;
      transform: translateY(-2px);
    }

    .login-right {
      flex: 1 1 55%;
      background: url('../template//img/kampus.png') center/cover no-repeat;
      position: relative;
    }

    .login-right::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(90, 141, 238, 0.3);
    }

    .text-gray-600 {
      color: #475569;
    }

    .font-bold {
      font-weight: 700;
      color: #5a8dee;
    }

    .font-bold:hover {
      color: #4b7bd8;
    }

    @media (max-width: 768px) {
      .login-right {
        display: none;
      }

      .login-left {
        flex: 1 1 100%;
        padding: 2rem;
      }
    }
  </style>
</head>

<body>
  <div class="login-wrapper">
    <!-- Left: Form -->
    <div class="login-left">
      <div class="auth-logo">
        <img src="../template/dist/assets/images/logo/logo.png" alt="Logo">
      </div>
      <h1 class="auth-title mb-1">Selamat Datang👋</h1>
      <p class="auth-subtitle mb-4">Masuk ke akun Anda untuk melanjutkan bimbingan skripsi.</p>

      <form action="login.php" method="post">
        <div class="form-group mb-3 position-relative">
          <input type="text" class="form-control" name="username" placeholder="Username" required>
          <i class="bi bi-person position-absolute top-50 end-0 translate-middle-y me-3 text-secondary"></i>
        </div>
        <div class="form-group mb-4 position-relative">
          <input type="password" class="form-control" name="password" placeholder="Password" required>
          <i class="bi bi-shield-lock position-absolute top-50 end-0 translate-middle-y me-3 text-secondary"></i>
        </div>
        <button type="submit" class="btn btn-primary w-100" name="login">Log in</button>
      </form>

      <div class="text-center mt-4">
        <p class="text-gray-600">Lupa password? <a href="#" class="font-bold">Reset di sini</a></p>
      </div>
    </div>

    <!-- Right: Image -->
    <div class="login-right"></div>
  </div>
</body>

</html>
