<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Instagram</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #a8d8ea, #dff6ff);
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      overflow: hidden;
    }

    /* latar belakang salju lembut */
    body::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 200%;
      height: 200%;
      background: transparent;
      z-index: -2;
    }

    canvas {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
    }

    .login-wrapper {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      z-index: 1;
    }

    .login-container {
      background: rgba(255, 255, 255, 0.9);
      border: 1px solid #cce7f0;
      padding: 40px 40px 25px;
      width: 350px;
      text-align: center;
      border-radius: 16px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.15);
      backdrop-filter: blur(8px);
    }

    .logo {
      font-family: 'Brush Script MT', cursive;
      font-size: 48px;
      margin-bottom: 20px;
      background: linear-gradient(90deg, #5dade2, #3498db, #1a5276);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: shine 3s linear infinite;
    }

    @keyframes shine {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .login-container input {
      width: 100%;
      padding: 12px;
      margin: 6px 0;
      border: 1px solid #bcd4e6;
      border-radius: 8px;
      font-size: 14px;
      background: #f7fbff;
      transition: 0.3s;
    }

    .login-container input:focus {
      border-color: #0095f6;
      outline: none;
      background: #fff;
      box-shadow: 0 0 8px rgba(0,149,246,0.5);
    }

    .login-container button {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      background: #0095f6;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      transition: 0.3s;
    }

    .login-container button:hover {
      background: #1877f2;
    }

    .divider {
      display: flex;
      align-items: center;
      margin: 15px 0;
      color: #8e8e8e;
      font-size: 13px;
      font-weight: bold;
    }

    .line {
      flex: 1;
      height: 1px;
      background: #dbdbdb;
    }

    .or {
      margin: 0 15px;
    }

    .facebook-login {
      color: #385185;
      font-weight: bold;
      font-size: 14px;
      text-decoration: none;
      display: block;
      margin-bottom: 10px;
    }

    .facebook-login:hover {
      text-decoration: underline;
    }

    .forgot-password {
      display: block;
      font-size: 12px;
      color: #00376b;
      text-decoration: none;
      margin-top: 5px;
    }

    .forgot-password:hover {
      text-decoration: underline;
    }

    .signup {
      border: 1px solid #cce7f0;
      background: rgba(255, 255, 255, 0.9);
      padding: 20px;
      width: 350px;
      text-align: center;
      font-size: 14px;
      border-radius: 16px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.15);
      backdrop-filter: blur(8px);
    }

    .signup a {
      color: #0095f6;
      font-weight: bold;
      text-decoration: none;
    }

    .signup a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <canvas id="snow"></canvas>

  <div class="login-wrapper">
    <div class="login-container">
      <div class="logo">Instagram</div>
      <form method="POST" action="proses_login.php">
        <input type="text" name="username" placeholder="Nomor telepon, nama pengguna, atau email" required />
        <input type="password" name="password" placeholder="Kata Sandi" required />
        <button type="submit">Masuk</button>
      </form>
      <div class="divider">
        <div class="line"></div>
        <div class="or">ATAU</div>
        <div class="line"></div>
      </div>
      <a href="#" class="facebook-login">Masuk dengan Facebook</a>
      <a href="#" class="forgot-password">Lupa kata sandi?</a>
    </div>
    <div class="signup">
      Belum punya akun? <a href="register.php">Buat akun</a>
    </div>
  </div>

  <script>
    // Animasi salju
    const canvas = document.getElementById("snow");
    const ctx = canvas.getContext("2d");

    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    let flakes = [];

    function Snowflake(x, y, radius, speed) {
      this.x = x;
      this.y = y;
      this.radius = radius;
      this.speed = speed;
      this.wind = Math.random() * 1 - 0.5;
    }

    Snowflake.prototype.update = function() {
      this.y += this.speed;
      this.x += this.wind;
      if (this.y > canvas.height) {
        this.y = 0;
        this.x = Math.random() * canvas.width;
      }
    };

    Snowflake.prototype.draw = function() {
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
      ctx.fillStyle = "white";
      ctx.fill();
    };

    function createFlakes() {
      for (let i = 0; i < 120; i++) {
        let x = Math.random() * canvas.width;
        let y = Math.random() * canvas.height;
        let radius = Math.random() * 3 + 1;
        let speed = Math.random() * 2 + 0.5;
        flakes.push(new Snowflake(x, y, radius, speed));
      }
    }

    function animate() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      for (let i = 0; i < flakes.length; i++) {
        flakes[i].update();
        flakes[i].draw();
      }
      requestAnimationFrame(animate);
    }

    createFlakes();
    animate();

    window.addEventListener("resize", function() {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
      flakes = [];
      createFlakes();
    });
  </script>
</body>
</html>
