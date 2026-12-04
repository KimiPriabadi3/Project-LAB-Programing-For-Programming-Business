<?php
session_start();
include "config/koneksi.php";
include "cek_cookie.php";

if (isset($_SESSION['userRole']) && $_SESSION['userRole'] == "admin") {
    header("Location: admin_dashboard.php");
    exit;
}

$halaman = "catalog";

$id = 0;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
}

$query = "SELECT products.*, brands.brandName
          FROM products
          JOIN brands ON products.brandID = brands.brandID
          WHERE products.productID = $id";
$result = mysqli_query($conn, $query);
$produk = mysqli_fetch_assoc($result);

$karakter = array(
    11 => array("Son Goku", "https://dragonball.fandom.com/wiki/Goku"),
    12 => array("Frieza", "https://dragonball.fandom.com/wiki/Frieza"),
    13 => array("Emilia", "https://rezero.fandom.com/wiki/Emilia"),
    14 => array("Vivian", "https://zenless-zone-zero.fandom.com/wiki/Vivian_Banshee")
);

$tema = null;
if ($produk && isset($karakter[$id])) {
    $tema = $karakter[$id];
}

$fileMusik = "asset/music/product" . $id . ".mp3";
$adaMusik = false;
if ($tema != null && file_exists($fileMusik)) {
    $adaMusik = true;
}

$quantity = "1";
$quantityError = "";
$sukses = "";

if ($produk && $_SERVER['REQUEST_METHOD'] == "POST") {
    if (!isset($_SESSION['userID'])) {
        header("Location: login.php");
        exit;
    }

    $quantity = "";
    if (isset($_POST['quantity'])) {
        $quantity = trim($_POST['quantity']);
    }

    if ($quantity == "") {
        $quantityError = "Quantity wajib diisi";
    } else if (!ctype_digit($quantity)) {
        $quantityError = "Quantity harus berupa angka bulat positif";
    } else if ((int)$quantity < 1) {
        $quantityError = "Quantity minimal 1";
    } else if ((int)$quantity > $produk['productStock']) {
        $quantityError = "Quantity tidak boleh melebihi stok (" . $produk['productStock'] . ")";
    }

    if ($quantityError == "") {
        $userID = (int)$_SESSION['userID'];
        $jumlah = (int)$quantity;

        $cek = mysqli_query($conn, "SELECT quantity FROM carts WHERE userID = $userID AND productID = $id");

        if (mysqli_num_rows($cek) > 0) {
            $row = mysqli_fetch_assoc($cek);
            $total = $row['quantity'] + $jumlah;

            if ($total > $produk['productStock']) {
                $quantityError = "Di keranjang sudah ada " . $row['quantity'] . " item, total tidak boleh melebihi stok (" . $produk['productStock'] . ")";
            } else {
                mysqli_query($conn, "UPDATE carts SET quantity = $total WHERE userID = $userID AND productID = $id");
                $sukses = "Berhasil ditambahkan ke keranjang";
            }
        } else {
            mysqli_query($conn, "INSERT INTO carts (userID, productID, quantity) VALUES ($userID, $id, $jumlah)");
            $sukses = "Berhasil ditambahkan ke keranjang";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Detail | L&amp;W</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="product_detail.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <section id="detail-section">
        <?php if (!$produk) { ?>
            <p id="kosong">Produk tidak ditemukan.</p>
            <a class="kembali" href="catalog.php">Kembali ke Catalog</a>
        <?php } else { ?>
            <div id="detail-box">
                <img src="asset/product/<?php echo htmlspecialchars($produk['productImage']); ?>" alt="<?php echo htmlspecialchars($produk['productName']); ?>">

                <div id="detail-info">
                    <p class="brand"><?php echo htmlspecialchars($produk['brandName']); ?></p>
                    <h1><?php echo htmlspecialchars($produk['productName']); ?></h1>
                    <p class="price">Rp <?php echo number_format($produk['productPrice'], 0, ',', '.'); ?></p>

                    <?php if ($produk['productStock'] == 0) { ?>
                        <p class="habis">Stok habis</p>
                    <?php } else { ?>
                        <p class="stok">Stok: <?php echo $produk['productStock']; ?></p>
                    <?php } ?>

                    <?php if ($produk['productDescription'] != "") { ?>
                        <p class="deskripsi"><?php echo htmlspecialchars($produk['productDescription']); ?></p>
                    <?php } else { ?>
                        <p class="deskripsi">Tidak ada deskripsi.</p>
                    <?php } ?>

                    <?php if ($tema != null) { ?>
                        <a class="about" href="<?php echo $tema[1]; ?>" target="_blank" rel="noopener">About <?php echo $tema[0]; ?></a>
                    <?php } ?>

                    <?php if ($adaMusik) { ?>
                        <audio id="musik" data-id="<?php echo $id; ?>" src="<?php echo $fileMusik; ?>" autoplay loop></audio>
                        <button type="button" id="btn-musik" title="Musik" aria-label="Musik">
                            <svg viewBox="0 0 24 24">
                                <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                                <g class="gelombang">
                                    <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                                    <path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path>
                                </g>
                                <line class="garis" x1="16" y1="9" x2="22" y2="15"></line>
                                <line class="garis" x1="22" y1="9" x2="16" y2="15"></line>
                            </svg>
                        </button>
                    <?php } ?>

                    <form method="POST" action="product_detail.php?id=<?php echo $id; ?>">
                        <label for="quantity">Quantity</label>
                        <input type="number" name="quantity" id="quantity" value="<?php echo htmlspecialchars($quantity); ?>">
                        <?php if ($quantityError != "") { ?>
                            <p class="error-msg"><?php echo $quantityError; ?></p>
                        <?php } ?>
                        <button type="submit" <?php if ($produk['productStock'] == 0) { echo "disabled"; } ?>>Add to Cart</button>
                    </form>

                    <?php if ($sukses != "") { ?>
                        <p class="sukses"><?php echo $sukses; ?></p>
                    <?php } ?>
                </div>
            </div>

            <a class="kembali" href="catalog.php">Kembali ke Catalog</a>
        <?php } ?>
    </section>

    <?php include "footer.php"; ?>

    <?php if ($adaMusik) { ?>
        <script src="product_detail.js"></script>
    <?php } ?>
</body>
</html>