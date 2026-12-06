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

if (!isset($_SESSION['checkout']) || !is_array($_SESSION['checkout']) || count($_SESSION['checkout']) == 0) {
    header("Location: cart.php");
    exit;
}

$daftarID = array();
foreach ($_SESSION['checkout'] as $pid) {
    $daftarID[] = (int)$pid;
}
$idList = implode(",", $daftarID);

$query = "SELECT carts.productID, carts.quantity, products.productName, products.productPrice,
                 products.productStock, brands.brandName
          FROM carts
          JOIN products ON carts.productID = products.productID
          JOIN brands ON products.brandID = brands.brandID
          WHERE carts.userID = $userID AND carts.productID IN ($idList)
          ORDER BY products.productID";
$result = mysqli_query($conn, $query);

$items = array();
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

if (count($items) == 0) {
    header("Location: cart.php");
    exit;
}

$grandTotal = 0;
foreach ($items as $item) {
    $grandTotal = $grandTotal + ($item['productPrice'] * $item['quantity']);
}

$alamat = "";
$alamatError = "";
$stokError = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (isset($_POST['alamat'])) {
        $alamat = trim($_POST['alamat']);
    }

    if ($alamat == "") {
        $alamatError = "Alamat pengiriman wajib diisi";
    } else if (strlen($alamat) < 15) {
        $alamatError = "Alamat pengiriman minimal 15 karakter";
    } else if (strlen($alamat) > 255) {
        $alamatError = "Alamat pengiriman maksimal 255 karakter";
    }

    foreach ($items as $item) {
        if ($item['quantity'] > $item['productStock']) {
            $stokError = "Stok " . $item['productName'] . " tidak mencukupi (sisa " . $item['productStock'] . "). Silakan kembali ke keranjang.";
            break;
        }
    }

    if ($alamatError == "" && $stokError == "") {
        $alamatAman = mysqli_real_escape_string($conn, $alamat);

        mysqli_begin_transaction($conn);

        mysqli_query($conn, "INSERT INTO transactions (userID, transactionDate, totalAmount, shippingAddress)
                             VALUES ($userID, CURDATE(), $grandTotal, '$alamatAman')");
        $transactionID = mysqli_insert_id($conn);

        foreach ($items as $item) {
            $pid = $item['productID'];
            $qty = $item['quantity'];
            $sub = $item['productPrice'] * $qty;

            mysqli_query($conn, "INSERT INTO transactiondetails (transactionID, productID, quantity, subtotalPrice)
                                 VALUES ($transactionID, $pid, $qty, $sub)");
            mysqli_query($conn, "UPDATE products SET productStock = productStock - $qty WHERE productID = $pid");
            mysqli_query($conn, "DELETE FROM carts WHERE userID = $userID AND productID = $pid");
        }

        mysqli_commit($conn);

        unset($_SESSION['checkout']);
        header("Location: history.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | L&amp;W</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="checkout.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <section id="checkout-section">
        <h1>Checkout</h1>

        <div id="checkout-layout">
            <form method="POST" action="checkout.php" id="shipping-box">
                <h2>Shipping Details</h2>

                <label for="alamat">Address</label>
                <textarea name="alamat" id="alamat" rows="5"><?php echo htmlspecialchars($alamat); ?></textarea>
                <?php if ($alamatError != "") { ?>
                    <p class="error-msg"><?php echo $alamatError; ?></p>
                <?php } ?>

                <?php if ($stokError != "") { ?>
                    <p class="error-msg"><?php echo htmlspecialchars($stokError); ?></p>
                <?php } ?>

                <button type="submit" class="btn-order">Place Order</button>
            </form>

            <div id="summary">
                <h2>Order Summary</h2>

                <?php foreach ($items as $item) { ?>
                    <div class="item">
                        <div>
                            <p class="brand"><?php echo htmlspecialchars($item['brandName']); ?></p>
                            <p class="nama"><?php echo htmlspecialchars($item['productName']); ?></p>
                            <p class="qty">Quantity: <?php echo $item['quantity']; ?></p>
                        </div>
                        <p class="harga">Rp <?php echo number_format($item['productPrice'], 0, ',', '.'); ?></p>
                    </div>
                <?php } ?>

                <p class="baris-total">
                    <span>Grand Total</span>
                    <span id="total">Rp <?php echo number_format($grandTotal, 0, ',', '.'); ?></span>
                </p>

                <a class="kembali" href="cart.php">Kembali ke Cart</a>
            </div>
        </div>
    </section>

    <?php include "footer.php"; ?>
</body>
</html>