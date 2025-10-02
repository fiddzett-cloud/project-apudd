<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Produk - Surgere Incipere</title>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #007CF0,#95ccff);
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
      padding: 20px 40px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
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
      gap: 24px;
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

    /* Main */
    .container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px;
    }

    h1 {
      text-align: center;
      font-size: 36px;
      margin-bottom: 40px;
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
    }

    .product-card {
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 10px 10px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transition: transform 0.3s ease;
    }

    .product-card:hover {
      transform: translateY(-5px);
    }

    .product-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
    }

    .product-card .info {
      padding: 16px;
    }

    .product-card .info h3 {
      font-size: 20px;
      margin-bottom: 8px;
    }

    .product-card .info p {
      font-size: 16px;
      margin-bottom: 12px;
      color: #444;
    }

    .product-card .info .price {
      font-weight: bold;
      font-size: 18px;
      color: #007CF0;
    }

    .cart-actions {
  margin-top: 12px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.cart-actions label {
  font-size: 14px;
}

.cart-actions input[type="number"] {
  width: 60px;
  padding: 4px;
  border: 1px solid #ccc;
  border-radius: 6px;
}

.cart-actions button {
  background-color: #007CF0;
  color: #fff;
  border: none;
  padding: 6px 12px;
  border-radius: 6px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.cart-actions button:hover {
  background-color: #005bb5;
}


    /* Responsive */
    @media (max-width: 768px) {
      .navbar {
        flex-direction: column;
        gap: 12px;
        padding: 15px 20px;
      }

      .navbar-menu {
        flex-wrap: wrap;
        justify-content: center;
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
      <a href="landingpage.php">Beranda</a>
      <a href="produk.php" class="active">Produk</a>
      <a href="about.php">Tentang Kami</a>
      <a href="#kontak">Kontak</a>
      <a href="../loginuser.php">Login</a>
    </div>
  </nav>

  <!-- Produk -->
  <div class="container">
    <h1>Koleksi Sepatu Kami</h1>
    <div class="product-grid">

      <!-- Produk 1 -->
<div class="product-card">
  <img src="../img/produk1.jpg" alt="Urban Runner">
  <div class="info">
    <h3>Varsity Jaket Casual </h3>
    <p>Jaket Casual untuk gaya aktif dan dinamis.</p>
    <div class="price">Rp 499.000</div>

    <!-- Tambahan form keranjang -->
    <div class="cart-actions">
      <label for="qty1">Jumlah:</label>
      <input type="number" id="qty1" name="qty1" min="1" value="1">
      <button type="button">Pesan Sekarang</button>
    </div>
  </div>
</div>

<div class="product-card">
  <img src="../img/produk2.jpg" alt="Urban Runner">
  <div class="info">
    <h3>Jaket Sport Tracktop</h3>
    <p>Jaket Vintage Pria dengan desain casual all seasons. </p>
    <div class="price">Rp 499.000</div>

    <!-- Tambahan form keranjang -->
    <div class="cart-actions">
      <label for="qty1">Jumlah:</label>
      <input type="number" id="qty1" name="qty1" min="1" value="1">
      <button type="button">Pesan Sekarang</button>
    </div>
  </div>
</div>

<div class="product-card">
  <img src="../img/produk3.webp" alt="Urban Runner">
  <div class="info">
    <h3>Queen Beer</h3>
    <p>Tracktop Vintage Jaket Harbour</p>
    <div class="price">Rp 499.000</div>

    <!-- Tambahan form keranjang -->
    <div class="cart-actions">
      <label for="qty1">Jumlah:</label>
      <input type="number" id="qty1" name="qty1" min="1" value="1">
      <button type="button">Pesan Sekarang</button>
    </div>
  </div>
</div>

<div class="product-card">
  <img src="../img/produk4.jpg" alt="Urban Runner">
  <div class="info">
    <h3>Jaket Adidas Original</h3>
    <p>Membuat outfit anda menjadi kalcer.</p>
    <div class="price">Rp 499.000</div>

    <!-- Tambahan form keranjang -->
    <div class="cart-actions">
      <label for="qty1">Jumlah:</label>
      <input type="number" id="qty1" name="qty1" min="1" value="1">
      <button type="button">Pesan Sekarang</button>
    </div>
  </div>
</div>


     
    </div>
  </div>

</body>
</html>
