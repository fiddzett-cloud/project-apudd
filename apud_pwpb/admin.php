<?php
// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$db = "project_apud";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

// Proses tambah produk
if (isset($_POST['add_product'])) {
  $name = $_POST['name'];
  $stock = (int) $_POST['stock'];
  $price = (int) $_POST['price'];

  if ($name && $stock >= 0 && $price >= 0) {
    $stmt = $conn->prepare("INSERT INTO products (name, stock, price) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $name, $stock, $price);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php");
    exit();
  }
}

// Proses update status pesanan
if (isset($_GET['update_order'])) {
  $order_id = (int) $_GET['update_order'];

  $result = $conn->query("SELECT status FROM orders WHERE id = $order_id");
  $order = $result->fetch_assoc();

  if ($order) {
    $current = $order['status'];
    $next = 'Selesai';
    if ($current === 'Diproses') $next = 'Dikirim';
    else if ($current === 'Dikirim') $next = 'Selesai';

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $next, $order_id);
    $stmt->execute();
    $stmt->close();
  }
  header("Location: admin.php");
  exit();
}

// Ambil data
$products = $conn->query("SELECT * FROM products");
$orders = $conn->query("SELECT o.id, o.customer, o.status, p.name AS product_name 
                        FROM orders o 
                        JOIN products p ON o.product_id = p.id");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin E-Commerce</title>
  <style>
    body { font-family: Arial; padding: 20px; }
    table { border-collapse: collapse; width: 100%; margin-bottom: 30px; }
    th, td { border: 1px solid #ccc; padding: 8px; }
    input[type="text"], input[type="number"] { padding: 5px; margin-right: 10px; }
  </style>
</head>
<body>

 <img src="img/logo.png" >

  <!-- ===== Produk Section ===== -->
  <h2>Manajemen Produk</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th><th>Nama</th><th>Stok</th><th>Harga (Rp)</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $products->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= $row['stock'] ?></td>
        <td><?= number_format($row['price'], 0, ',', '.') ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <h3>Tambah Produk</h3>
  <form method="POST">
    <input type="text" name="name" placeholder="Nama Produk" required>
    <input type="number" name="stock" placeholder="Stok" min="0" required>
    <input type="number" name="price" placeholder="Harga" min="0" required>
    <button type="submit" name="add_product">Tambah</button>
  </form>

  <hr>

  <!-- ===== Pesanan Section ===== -->
  <h2>Manajemen Pesanan</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th><th>Pelanggan</th><th>Produk</th><th>Status</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $orders->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['customer']) ?></td>
        <td><?= htmlspecialchars($row['product_name']) ?></td>
        <td><?= $row['status'] ?></td>
        <td>
          <?php if ($row['status'] !== 'Selesai'): ?>
            <a href="?update_order=<?= $row['id'] ?>">Update Status</a>
          <?php else: ?>
            Selesai
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

</body>
</html>
