<?php
session_start();
include "config/koneksi.php";
include "cek_cookie.php";

if (!isset($_SESSION['userRole']) || $_SESSION['userRole'] != "admin") {
    header("Location: login.php");
    exit;
}

$halaman = "products";

$pesan = "";
$jenisPesan = "";
if (isset($_SESSION['pesan_produk'])) {
    $pesan = $_SESSION['pesan_produk'];
    $jenisPesan = $_SESSION['jenis_produk'];
    unset($_SESSION['pesan_produk']);
    unset($_SESSION['jenis_produk']);
}

if (isset($_GET['hapus'])) {
    $hapusID = (int)$_GET['hapus'];

    $cek = mysqli_query($conn, "SELECT COUNT(*) AS total FROM transactiondetails WHERE productID = $hapusID");
    $dipakai = mysqli_fetch_assoc($cek)['total'];

    if ($dipakai > 0) {
        $_SESSION['pesan_produk'] = "Produk tidak bisa dihapus karena sudah tercatat di " . $dipakai . " transaksi";
        $_SESSION['jenis_produk'] = "error";
    } else {
        mysqli_query($conn, "DELETE FROM products WHERE productID = $hapusID");
        if (mysqli_affected_rows($conn) > 0) {
            $_SESSION['pesan_produk'] = "Produk berhasil dihapus";
            $_SESSION['jenis_produk'] = "sukses";
        } else {
            $_SESSION['pesan_produk'] = "Produk tidak ditemukan";
            $_SESSION['jenis_produk'] = "error";
        }
    }

    header("Location: admin_products.php");
    exit;
}

$hasil = mysqli_query($conn, "SELECT products.*, brands.brandName
                              FROM products
                              JOIN brands ON products.brandID = brands.brandID
                              ORDER BY products.productID");
$daftarProduk = array();
while ($row = mysqli_fetch_assoc($hasil)) {
    $daftarProduk[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Product | L&amp;W</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin_products.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <section id="produk-section">
        <div id="produk-atas">
            <h1>Manage Product</h1>
            <a class="tombol" href="admin_product_form.php">Add Products</a>
        </div>

        <?php if ($pesan != "") { ?>
            <p class="pesan <?php echo $jenisPesan; ?>"><?php echo htmlspecialchars($pesan); ?></p>
        <?php } ?>

        <div id="produk-box">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($daftarProduk) == 0) { ?>
                        <tr>
                            <td colspan="7" class="kosong">Belum ada produk.</td>
                        </tr>
                    <?php } ?>

                    <?php foreach ($daftarProduk as $p) { ?>
                        <tr>
                            <td><?php echo $p['productID']; ?></td>
                            <td><img src="asset/product/<?php echo htmlspecialchars($p['productImage']); ?>" alt="<?php echo htmlspecialchars($p['productName']); ?>"></td>
                            <td class="nama"><?php echo htmlspecialchars($p['productName']); ?></td>
                            <td><?php echo htmlspecialchars($p['brandName']); ?></td>
                            <td>Rp <?php echo number_format($p['productPrice'], 0, ',', '.'); ?></td>
                            <td><?php echo $p['productStock']; ?></td>
                            <td>
                                <a class="edit" href="admin_product_form.php?id=<?php echo $p['productID']; ?>">Edit</a>
                                <a class="hapus" href="admin_products.php?hapus=<?php echo $p['productID']; ?>" onclick="return confirm('Hapus produk ini?')">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php include "footer.php"; ?>
</body>
</html>