<?php
session_start();
include "config/koneksi.php";
include "cek_cookie.php";

if (!isset($_SESSION['userRole']) || $_SESSION['userRole'] != "admin") {
    header("Location: login.php");
    exit;
}

$halaman = "dashboard";

$hasilProduk = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$totalProduk = mysqli_fetch_assoc($hasilProduk)['total'];

$hasilBrand = mysqli_query($conn, "SELECT COUNT(*) AS total FROM brands");
$totalBrand = mysqli_fetch_assoc($hasilBrand)['total'];

$hasilTransaksi = mysqli_query($conn, "SELECT COUNT(*) AS total FROM transactions");
$totalTransaksi = mysqli_fetch_assoc($hasilTransaksi)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | L&amp;W</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin_dashboard.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <section id="dashboard-section">
        <h1>Dashboard</h1>
        <p id="sapaan">Selamat datang, <?php echo htmlspecialchars($_SESSION['userName']); ?>. Berikut ringkasan data toko L&amp;W.</p>

        <div id="kartu-wrapper">
            <div class="kartu">
                <p class="label">Total Products</p>
                <p class="angka"><?php echo $totalProduk; ?></p>
                <a class="tombol" href="admin_products.php">Manage Product</a>
            </div>

            <div class="kartu">
                <p class="label">Total Brands</p>
                <p class="angka"><?php echo $totalBrand; ?></p>
                <a class="tombol" href="admin_brands.php">Manage Brand</a>
            </div>

            <div class="kartu">
                <p class="label">Total Transactions</p>
                <p class="angka"><?php echo $totalTransaksi; ?></p>
                <a class="tombol" href="admin_transactions.php">View Transaction</a>
            </div>
        </div>
    </section>

    <?php include "footer.php"; ?>
</body>
</html>