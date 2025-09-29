<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- GSAP CDN -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

  <!-- Custom Styles -->
  <style>
    body {
      background: linear-gradient(135deg, #121212, #1c1c1c);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', sans-serif;
      overflow: hidden;
      color: #fff;
    }

    .login-box {
      background: #222;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 255, 170, 0.2);
      width: 100%;
      max-width: 420px;
      position: relative;
    }

    .login-box h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #00ffcc;
      font-weight: bold;
    }

    .form-control {
      background: #111;
      color: #fff;
      border: 1px solid #333;
    }

    .form-control:focus {
      background: #111;
      border-color: #00ffcc;
      box-shadow: 0 0 10px #00ffcc;
      color: #fff;
    }

    .btn-login {
      background: #00ffcc;
      color: #000;
      border: none;
      transition: 0.3s ease;
      font-weight: 600;
    }

    .btn-login:hover {
      background: #00bfa6;
      box-shadow: 0 0 15px #00ffcc;
      transform: scale(1.03);
    }

    .glow-line {
      height: 4px;
      background: linear-gradient(90deg, transparent, #00ffcc, transparent);
      border-radius: 2px;
      margin-bottom: 30px;
      opacity: 0.5;
      animation: glow 2s linear infinite;
    }

    @keyframes glow {
      0% { background-position: 0% }
      100% { background-position: 100% }
    }
  </style>
</head>
<body>

  <div class="login-box" id="loginBox">
    <div class="glow-line"></div>
    <h2>Admin Login</h2>
    <form method="POST" action="admin_login.php">
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" placeholder="admin@example.com" required>
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" placeholder="********" required>
      </div>
      <div class="d-grid">
        <button type="submit" class="btn btn-login">Login</button>
      </div>
    </form>
  </div>

  <!-- GSAP Animation -->
  <script>
    gsap.from("#loginBox", {
      duration: 1,
      opacity: 0,
      y: 50,
      ease: "power3.out"
    });
  </script>

</body>
</html>
