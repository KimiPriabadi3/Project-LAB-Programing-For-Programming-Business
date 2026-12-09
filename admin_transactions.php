<?php
session_start();
include "config/koneksi.php";
include "cek_cookie.php";

if (!isset($_SESSION['userRole']) || $_SESSION['userRole'] != "admin") {
    header("Location: login.php");
    exit;
}

$halaman = "transactions";

$result = mysqli_query($conn, "SELECT transactions.*, users.userName
                               FROM transactions
                               JOIN users ON transactions.userID = users.userID
                               ORDER BY transactions.transactionID DESC");

$transaksi = array();
while ($row = mysqli_fetch_assoc($result)) {
    $tid = $row['transactionID'];

    $detail = mysqli_query($conn, "SELECT transactiondetails.quantity, transactiondetails.subtotalPrice,
                                          products.productName, products.productImage, brands.brandName
                                   FROM transactiondetails
                                   JOIN products ON transactiondetails.productID = products.productID
                                   JOIN brands ON products.brandID = brands.brandID
                                   WHERE transactiondetails.transactionID = $tid");

    $row['items'] = array();
    while ($d = mysqli_fetch_assoc($detail)) {
        $row['items'][] = $d;
    }

    $transaksi[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Transactions | L&amp;W</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin_transactions.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <section id="transaksi-section">
        <h1>View Transactions</h1>

        <?php if (count($transaksi) == 0) { ?>
            <div id="transaksi-kosong">
                <p>Belum ada transaksi.</p>
            </div>
        <?php } else { ?>
            <?php foreach ($transaksi as $t) { ?>
                <div class="transaksi">
                    <div class="transaksi-atas">
                        <p class="id">Transaction ID: <?php echo $t['transactionID']; ?></p>
                        <p class="tanggal"><?php echo date("d M Y", strtotime($t['transactionDate'])); ?></p>
                    </div>

                    <div class="info">
                        <p><span>User</span><?php echo htmlspecialchars($t['userName']); ?></p>
                        <p><span>Delivery Address</span><?php echo nl2br(htmlspecialchars($t['shippingAddress'])); ?></p>
                    </div>

                    <div class="daftar-item">
                        <?php foreach ($t['items'] as $d) { ?>
                            <div class="item">
                                <img src="asset/product/<?php echo htmlspecialchars($d['productImage']); ?>" alt="<?php echo htmlspecialchars($d['productName']); ?>">
                                <div class="detail">
                                    <p class="brand"><?php echo htmlspecialchars($d['brandName']); ?></p>
                                    <p class="nama"><?php echo htmlspecialchars($d['productName']); ?></p>
                                    <p class="qty">Quantity: <?php echo $d['quantity']; ?></p>
                                </div>
                                <p class="subtotal">Rp <?php echo number_format($d['subtotalPrice'], 0, ',', '.'); ?></p>
                            </div>
                        <?php } ?>
                    </div>

                    <p class="total"><span>Total</span>Rp <?php echo number_format($t['totalAmount'], 0, ',', '.'); ?></p>
                </div>
            <?php } ?>
        <?php } ?>
    </section>

    <?php include "footer.php"; ?>
</body>
</html>