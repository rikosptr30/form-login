<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Buat Akun Instagram - Nusantara Budaya</title>
  <style>
    body {
      height: 100vh;
      background: linear-gradient(135deg, #f2e8d5, #b08d57);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Segoe UI", sans-serif;
      color: #4b3b2b;
    }

    .register-container {
      background-color: rgba(255, 248, 237, 0.95);
      border-radius: 14px;
      width: 400px;
      padding: 40px 30px;
      text-align: center;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    .logo {
      font-family: "Brush Script MT", cursive;
      font-size: 42px;
      margin-bottom: 20px;
      color: #a16207;
      text-shadow: 1px 1px 2px #b89b6a;
    }

    input {
      width: 100%;
      padding: 13px;
      margin-bottom: 14px;
      border: 1.5px solid #d1b89e;
      border-radius: 6px;
      background: #fff7e6;
      font-size: 15px;
      color: #4b3b2b;
      font-weight: 600;
    }

    input:focus {
      border-color: #a16207;
      outline: none;
      background: #fff9f2;
    }

    button {
      width: 100%;
      padding: 12px;
      background: linear-gradient(to right, #c68430, #8b5e3c);
      border: none;
      border-radius: 7px;
      color: white;
      font-weight: 700;
      font-size: 16px;
      cursor: pointer;
      margin-top: 10px;
    }

    button:hover {
      background: linear-gradient(to right, #8b5e3c, #c68430);
    }

    .login-link {
      margin-top: 18px;
      font-size: 14px;
      font-weight: 600;
    }

    .login-link a {
      color: #ad7c26;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="register-container">
    <div class="logo">Instagram</div>
    <form action="proses_register.php" method="POST">
      <input type="text" name="username" placeholder="Nama pengguna" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="phone" placeholder="Nomor telepon (opsional)">
      <input type="password" name="password" placeholder="Kata sandi" required>
      <button type="submit">Daftar</button>
    </form>
    <div class="login-link">
      Sudah punya akun? <a href="index.php">Masuk</a>
    </div>
  </div>
</body>
</html>
