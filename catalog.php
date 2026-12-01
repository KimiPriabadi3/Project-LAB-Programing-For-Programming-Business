<?php
session_start();
include "config/koneksi.php";
include "cek_cookie.php";

if (isset($_SESSION['userRole']) && $_SESSION['userRole'] == "admin") {
    header("Location: admin_dashboard.php");
    exit;
}

$halaman = "catalog";

$search = "";
$brandFilter = 0;
$sort = "newest";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}
if (isset($_GET['brand'])) {
    $brandFilter = (int)$_GET['brand'];
}
if (isset($_GET['sort'])) {
    $sort = $_GET['sort'];
}

$searchSafe = mysqli_real_escape_string($conn, $search);

$query = "SELECT products.*, brands.brandName
          FROM products
          JOIN brands ON products.brandID = brands.brandID
          WHERE products.productName LIKE '%$searchSafe%'";

if ($brandFilter > 0) {
    $query .= " AND products.brandID = $brandFilter";
}

if ($sort == "highest") {
    $query .= " ORDER BY products.productPrice DESC";
} else if ($sort == "lowest") {
    $query .= " ORDER BY products.productPrice ASC";
} else if ($sort == "oldest") {
    $query .= " ORDER BY products.productID ASC";
} else {
    $query .= " ORDER BY products.productID DESC";
}

$result = mysqli_query($conn, $query);
$total = mysqli_num_rows($result);

$brands = mysqli_query($conn, "SELECT * FROM brands ORDER BY brandName");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalog | L&amp;W</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="catalog.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <section id="catalog-section">
        <h1>Catalog Parfum</h1>

        <form method="GET" action="catalog.php" id="filter-form">
            <input type="text" name="search" placeholder="Cari nama parfum..." value="<?php echo htmlspecialchars($search); ?>">

            <select name="brand">
                <option value="0">All Brands</option>
                <?php while ($b = mysqli_fetch_assoc($brands)) { ?>
                    <option value="<?php echo $b['brandID']; ?>" <?php if ($brandFilter == $b['brandID']) { echo "selected"; } ?>>
                        <?php echo htmlspecialchars($b['brandName']); ?>
                    </option>
                <?php } ?>
            </select>

            <select name="sort">
                <option value="newest" <?php if ($sort == "newest") { echo "selected"; } ?>>Newest</option>
                <option value="oldest" <?php if ($sort == "oldest") { echo "selected"; } ?>>Oldest</option>
                <option value="highest" <?php if ($sort == "highest") { echo "selected"; } ?>>Highest Price</option>
                <option value="lowest" <?php if ($sort == "lowest") { echo "selected"; } ?>>Lowest Price</option>
            </select>

            <button type="submit">Apply</button>
        </form>

        <p id="total-hasil">Results: <?php echo $total; ?> products</p>

        <?php if ($total == 0) { ?>
            <p id="kosong">Produk tidak ditemukan.</p>
        <?php } ?>

        <div id="product-list">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <a class="product-card" href="product_detail.php?id=<?php echo $row['productID']; ?>">
                    <img src="asset/product/<?php echo htmlspecialchars($row['productImage']); ?>" alt="<?php echo htmlspecialchars($row['productName']); ?>">
                    <p class="brand"><?php echo htmlspecialchars($row['brandName']); ?></p>
                    <h3><?php echo htmlspecialchars($row['productName']); ?></h3>
                    <p class="price">Rp <?php echo number_format($row['productPrice'], 0, ',', '.'); ?></p>
                    <?php if ($row['productStock'] == 0) { ?>
                        <p class="habis">Stok habis</p>
                    <?php } ?>
                </a>
            <?php } ?>
        </div>
    </section>

    <?php include "footer.php"; ?>
</body>
</html>