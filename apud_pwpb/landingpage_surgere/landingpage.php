<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SURGERE</title>

  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #0084ff, #58aeff, #ffffff);
      background-attachment: fixed;
      background-repeat: no-repeat;
      background-size: cover;
      color: #000;
    }

    /* Navbar */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #ffffff;
      padding: 15px 40px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .navbar-profile {
      display: flex;
      align-items: center;
      gap: 12px;
      font-family: 'Times New Roman', Times, serif;
    }

    .navbar-profile img {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      border: 2px solid #000000;
      object-fit: cover;
    }

    .navbar-profile .name {
      font-weight: 700;
      font-size: 18px;
    }

    .navbar-menu {
      display: flex;
      gap: 20px;
    }

    .navbar-menu a {
      color: #000;
      text-decoration: none;
      font-weight: 600;
      font-size: 16px;
      padding: 8px 12px;
      border-radius: 6px;
      transition: background-color 0.3s ease;
    }

    .navbar-menu a:hover,
    .navbar-menu a.active {
      background-color: #f0f0f0;
    }

    /* Main content */
    main {
      max-width: 1100px;
      margin: 0 auto;
      padding: 60px 20px;
    }

    header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 40px;
      text-align: left;
    }

    .text-content {
      flex: 1 1 400px;
    }

    header h1 {
      font-size: 42px;
      font-weight: 700;
      color: #fff;
      margin-top: 90px;
      margin-bottom: 10px;
      font-family: 'Cinzel', serif;
    }

    header p {
      font-size: 18px;
      color: #f5f5f5;
      margin-bottom: 20px;
    }

    .shop {
      padding: 10px 20px;
      font-size: 16px;
      background-color: #ffffff;
      color: #0084ff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    .shop:hover {
      background-color: #0084ff;
      color: #fff;
    }

    .brand {
      flex: 1 1 300px;
      max-width: 300px;
      display: block;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .navbar {
        flex-direction: column;
        gap: 12px;
        padding: 15px 20px;
      }

      .navbar-menu {
        gap: 12px;
        flex-wrap: wrap;
        justify-content: center;
        width: 100%;
      }

      header {
        flex-direction: column-reverse;
        text-align: center;
      }

      .text-content {
        flex: 1 1 auto;
      }

      .brand {
        max-width: 200px;
        margin-bottom: 20px;
      }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <div class="navbar-profile">
      <img src="../img/logobrandsurgere.png" alt="Profil" />
      <span class="name">SURGERE INCIPERE</span>
    </div>
    <div class="navbar-menu">
      <a href="#beranda" class="active">Beranda</a>
      <a href="produk.php">Produk</a>
      <a href="about.php">Tentang Kami</a>
      <a href="#kontak">Kontak</a>
      <a href="../loginuser.php">Login</a>
    </div>
  </nav>

  <!-- Main Section -->
  <main>
    <header>
      <div class="text-content">
        <h1>Surgere Incipere</h1>
        <p
          > “Surgere Incipere adalah merek sepatu yang melambangkan keberanian untuk bangkit dan memulai langkah baru. Kami menghadirkan desain elegan, kualitas premium, dan kenyamanan optimal agar setiap langkah terasa penuh percaya diri.”
          
          ---
      
          </p>
          <form action="produk.php" method="get">
            <button type="submit" class="shop">Lihat Produk</button>
            <button type="submit" class="shop">Masuk Sebagai Admin</button>
          </form>
          
      </div>
      <img src="../img/logobrandsurgere.png" alt="Logo Brand" class="brand" />
    </header>
  </main>

</body>
</html>
