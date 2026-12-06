<?php
session_start();
include "config/koneksi.php";
include "cek_cookie.php";

if (!isset($_SESSION['userRole'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['userRole'] == "admin") {
    header("Location: admin_dashboard.php");
    exit;
}

$halaman = "cart";
$userID = (int)$_SESSION['userID'];

if (isset($_GET['hapus'])) {
    $hapusID = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM carts WHERE userID = $userID AND productID = $hapusID");
    header("Location: cart.php");
    exit;
}

$query = "SELECT carts.productID, carts.quantity, products.productName, products.productPrice,
                 products.productStock, products.productImage, brands.brandName
          FROM carts
          JOIN products ON carts.productID = products.productID
          JOIN brands ON products.brandID = brands.brandID
          WHERE carts.userID = $userID
          ORDER BY products.productID";
$result = mysqli_query($conn, $query);

$items = array();
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

$qtyInput = array();
$dicentang = array();
$errorQty = array();
$errorPilih = "";

foreach ($items as $item) {
    $qtyInput[$item['productID']] = $item['quantity'];
}

if ($_SERVER['REQUEST_METHOD'] == "POST" && count($items) > 0) {
    if (isset($_POST['pilih']) && is_array($_POST['pilih'])) {
        foreach ($_POST['pilih'] as $p) {
            $dicentang[] = (int)$p;
        }
    }

    foreach ($items as $item) {
        $pid = $item['productID'];
        $nilai = "";
        if (isset($_POST['qty'][$pid]) && !is_array($_POST['qty'][$pid])) {
            $nilai = trim($_POST['qty'][$pid]);
        }
        $qtyInput[$pid] = $nilai;

        if ($nilai == "") {
            $errorQty[$pid] = "Quantity wajib diisi";
        } else if (!ctype_digit($nilai)) {
            $errorQty[$pid] = "Quantity harus berupa angka bulat positif";
        } else if ((int)$nilai < 1) {
            $errorQty[$pid] = "Quantity minimal 1";
        } else if ((int)$nilai > $item['productStock']) {
            $errorQty[$pid] = "Quantity tidak boleh melebihi stok (" . $item['productStock'] . ")";
        }
    }

    $terpilih = array();
    foreach ($items as $item) {
        if (in_array($item['productID'], $dicentang)) {
            $terpilih[] = $item['productID'];
        }
    }

    if (count($errorQty) == 0 && count($terpilih) == 0) {
        $errorPilih = "Pilih minimal satu produk untuk di-checkout";
    }

    if (count($errorQty) == 0 && $errorPilih == "") {
        foreach ($items as $item) {
            $pid = $item['productID'];
            $jumlah = (int)$qtyInput[$pid];
            mysqli_query($conn, "UPDATE carts SET quantity = $jumlah WHERE userID = $userID AND productID = $pid");
        }

        $_SESSION['checkout'] = $terpilih;
        header("Location: checkout.php");
        exit;
    }
}

$totalTerpilih = 0;
foreach ($items as $item) {
    $pid = $item['productID'];
    if (in_array($pid, $dicentang) && ctype_digit((string)$qtyInput[$pid])) {
        $totalTerpilih = $totalTerpilih + ($item['productPrice'] * (int)$qtyInput[$pid]);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart | L&amp;W</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="cart.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <section id="cart-section">
        <h1>Shopping Cart</h1>

        <?php if (count($items) == 0) { ?>
            <div id="cart-kosong">
                <p>Keranjang kamu masih kosong.</p>
                <a class="tombol" href="catalog.php">Lihat Catalog</a>
            </div>
        <?php } else { ?>
            <form method="POST" action="cart.php" id="cart-layout">
                <div id="cart-list">
                    <table>
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="pilih-semua"></th>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item) { ?>
                                <?php $pid = $item['productID']; ?>
                                <?php $qtySekarang = $qtyInput[$pid]; ?>
                                <?php
                                $subtotal = 0;
                                if (ctype_digit((string)$qtySekarang)) {
                                    $subtotal = $item['productPrice'] * (int)$qtySekarang;
                                }
                                ?>
                                <tr class="baris" data-harga="<?php echo $item['productPrice']; ?>">
                                    <td>
                                        <input type="checkbox" class="pilih" name="pilih[]" value="<?php echo $pid; ?>" <?php if (in_array($pid, $dicentang)) { echo "checked"; } ?>>
                                    </td>
                                    <td>
                                        <div class="produk">
                                            <img src="asset/product/<?php echo htmlspecialchars($item['productImage']); ?>" alt="<?php echo htmlspecialchars($item['productName']); ?>">
                                            <div>
                                                <p class="brand"><?php echo htmlspecialchars($item['brandName']); ?></p>
                                                <p class="nama"><?php echo htmlspecialchars($item['productName']); ?></p>
                                                <p class="stok">Stok: <?php echo $item['productStock']; ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp <?php echo number_format($item['productPrice'], 0, ',', '.'); ?></td>
                                    <td>
                                        <input type="number" class="qty" name="qty[<?php echo $pid; ?>]" value="<?php echo htmlspecialchars($qtySekarang); ?>">
                                        <?php if (isset($errorQty[$pid])) { ?>
                                            <p class="error-msg"><?php echo $errorQty[$pid]; ?></p>
                                        <?php } ?>
                                    </td>
                                    <td class="subtotal">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                                    <td>
                                        <a class="hapus" href="cart.php?hapus=<?php echo $pid; ?>" onclick="return confirm('Hapus produk ini dari keranjang?')">Delete</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div id="summary">
                    <h2>Order Summary</h2>
                    <p class="baris-total">
                        <span>Selected Total</span>
                        <span id="total">Rp <?php echo number_format($totalTerpilih, 0, ',', '.'); ?></span>
                    </p>
                    <?php if ($errorPilih != "") { ?>
                        <p class="error-msg"><?php echo $errorPilih; ?></p>
                    <?php } ?>
                    <button type="submit" class="btn-checkout">Proceed to Checkout</button>
                </div>
            </form>
        <?php } ?>
    </section>

    <?php include "footer.php"; ?>

    <?php if (count($items) > 0) { ?>
        <script src="cart.js"></script>
    <?php } ?>
</body>
</html>