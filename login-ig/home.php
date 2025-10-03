<?php
session_start();

// kalau belum login, kembalikan ke login
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Instagram Nusantara</title>
  <style>
    body {
      margin: 0;
      font-family: "Segoe UI", sans-serif;
      background: #fafafa;
      color: #333;
    }

    /* Navbar */
    .navbar {
      background: #fff;
      border-bottom: 1px solid #ddd;
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 10;
    }
    .navbar .logo {
      font-family: "Brush Script MT", cursive;
      font-size: 28px;
      color: #262626;
    }
    .navbar input {
      padding: 6px 10px;
      border: 1px solid #ddd;
      border-radius: 6px;
      width: 250px;
      background: #fafafa;
    }
    .navbar .menu {
      display: flex;
      gap: 18px;
      align-items: center;
    }
    .navbar .menu a {
      text-decoration: none;
      color: #333;
      font-size: 14px;
      font-weight: 600;
    }

    /* Layout */
    .container {
      display: flex;
      max-width: 1000px;
      margin: 20px auto;
      gap: 20px;
    }

    /* Feed */
    .feed {
      flex: 2;
    }
    .post {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      margin-bottom: 20px;
    }
    .post-header {
      display: flex;
      align-items: center;
      padding: 10px;
      font-weight: 600;
    }
    .post-header img {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      margin-right: 10px;
    }
    .post img {
      width: 100%;
      display: block;
      border-top: 1px solid #ddd;
      border-bottom: 1px solid #ddd;
    }
    .post-content {
      padding: 10px;
      font-size: 14px;
    }

    /* Sidebar */
    .sidebar {
      flex: 1;
      position: sticky;
      top: 80px;
    }
    .profile {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 20px;
    }
    .profile img {
      width: 55px;
      height: 55px;
      border-radius: 50%;
    }
    .profile-info {
      font-size: 14px;
    }
    .profile-info .name {
      font-weight: 600;
    }
    .logout-btn {
      margin-top: 15px;
      display: inline-block;
      background: #c68430;
      color: #fff;
      padding: 6px 12px;
      font-size: 13px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
    }
    .logout-btn:hover {
      background: #8b5e3c;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <div class="navbar">
    <div class="logo">Instagram</div>
    <input type="text" placeholder="Cari" />
    <div class="menu">
      <a href="home.php">🏠 Beranda</a>
      <a href="profile.php">👤 Profil</a>
      <a href="logout.php">🚪 Keluar</a>
    </div>
  </div>

  <div class="container">
    <!-- Feed -->
    <div class="feed">
      <div class="post">
        <div class="post-header">
          <img src="https://i.pravatar.cc/150?img=5" alt="profil">
          <span><?php echo htmlspecialchars($username); ?></span>
        </div>
        <img src="https://picsum.photos/600/400?random=1" alt="postingan">
        <div class="post-content">
          <b><?php echo htmlspecialchars($username); ?></b> Selamat datang di Instagram Nusantara 🎉
        </div>
      </div>

      <div class="post">
        <div class="post-header">
          <img src="https://i.pravatar.cc/150?img=12" alt="profil">
          <span>nusantara_feed</span>
        </div>
        <img src="https://picsum.photos/600/400?random=2" alt="postingan">
        <div class="post-content">
          <b>nusantara_feed</b> Budaya kita, identitas kita 🇮🇩
        </div>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
      <div class="profile">
        <img src="https://i.pravatar.cc/150?img=3" alt="user">
        <div class="profile-info">
          <div class="name"><?php echo htmlspecialchars($username); ?></div>
          <div class="bio">Pengguna Nusantara</div>
        </div>
      </div>
      <a href="logout.php" class="logout-btn">Keluar</a>
    </div>
  </div>
</body>
</html>
