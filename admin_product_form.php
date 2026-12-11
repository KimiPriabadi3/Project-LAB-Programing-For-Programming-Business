<?php
session_start();
include "config/koneksi.php";
include "cek_cookie.php";

if (!isset($_SESSION['userRole']) || $_SESSION['userRole'] != "admin") {
    header("Location: login.php");
    exit;
}

$halaman = "products";

$id = 0;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
}
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['productID'])) {
    $id = (int)$_POST['productID'];
}

$produkLama = null;
if ($id > 0) {
    $hasilLama = mysqli_query($conn, "SELECT * FROM products WHERE productID = $id");
    $produkLama = mysqli_fetch_assoc($hasilLama);

    if (!$produkLama) {
        $_SESSION['pesan_produk'] = "Produk tidak ditemukan";
        $_SESSION['jenis_produk'] = "error";
        header("Location: admin_products.php");
        exit;
    }
}

$hasilBrand = mysqli_query($conn, "SELECT * FROM brands ORDER BY brandName");
$daftarBrand = array();
while ($row = mysqli_fetch_assoc($hasilBrand)) {
    $daftarBrand[] = $row;
}

$brandID = "";
$nama = "";
$harga = "";
$stok = "";
$deskripsi = "";

$brandError = "";
$namaError = "";
$hargaError = "";
$stokError = "";
$deskripsiError = "";
$gambarError = "";

if ($produkLama) {
    $brandID = $produkLama['brandID'];
    $nama = $produkLama['productName'];
    $harga = $produkLama['productPrice'];
    $stok = $produkLama['productStock'];
    $deskripsi = $produkLama['productDescription'];
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $brandID = "";
    $nama = "";
    $harga = "";
    $stok = "";
    $deskripsi = "";

    if (isset($_POST['brandID'])) {
        $brandID = trim($_POST['brandID']);
    }
    if (isset($_POST['productName'])) {
        $nama = trim($_POST['productName']);
    }
    if (isset($_POST['productPrice'])) {
        $harga = trim($_POST['productPrice']);
    }
    if (isset($_POST['productStock'])) {
        $stok = trim($_POST['productStock']);
    }
    if (isset($_POST['productDescription'])) {
        $deskripsi = trim($_POST['productDescription']);
    }

    $brandAda = false;
    foreach ($daftarBrand as $b) {
        if ($b['brandID'] == $brandID) {
            $brandAda = true;
        }
    }
    if ($brandID == "") {
        $brandError = "Brand wajib dipilih";
    } else if (!$brandAda) {
        $brandError = "Brand harus dipilih dari daftar yang ada";
    }

    if ($nama == "") {
        $namaError = "Name wajib diisi";
    } else if (strlen($nama) < 3) {
        $namaError = "Name minimal 3 karakter";
    } else if (strlen($nama) > 100) {
        $namaError = "Name maksimal 100 karakter";
    }

    if ($harga == "") {
        $hargaError = "Price wajib diisi";
    } else if (!ctype_digit($harga)) {
        $hargaError = "Price harus berupa angka bulat (tanpa titik atau koma)";
    } else if ((int)$harga < 1) {
        $hargaError = "Price harus lebih dari 0";
    } else if ((int)$harga > 1000000000) {
        $hargaError = "Price maksimal 1.000.000.000";
    }

    if ($stok == "") {
        $stokError = "Stock wajib diisi";
    } else if (!ctype_digit($stok)) {
        $stokError = "Stock harus berupa angka bulat (tanpa titik atau koma)";
    } else if ((int)$stok > 1000000) {
        $stokError = "Stock maksimal 1.000.000";
    }

    if (strlen($deskripsi) > 255) {
        $deskripsiError = "Description maksimal 255 karakter";
    }

    $adaFile = false;
    if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] != UPLOAD_ERR_NO_FILE) {
        $adaFile = true;
    }

    if (!$adaFile) {
        if (!$produkLama) {
            $gambarError = "Image wajib diupload";
        }
    } else {
        $file = $_FILES['productImage'];
        $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($file['error'] == UPLOAD_ERR_INI_SIZE || $file['error'] == UPLOAD_ERR_FORM_SIZE) {
            $gambarError = "Ukuran gambar terlalu besar (maksimal 2 MB)";
        } else if ($file['error'] != UPLOAD_ERR_OK) {
            $gambarError = "Gagal mengupload gambar, silakan coba lagi";
        } else if ($ekstensi != "jpg" && $ekstensi != "png") {
            $gambarError = "Image harus berformat .jpg atau .png";
        } else if ($file['size'] > 2097152) {
            $gambarError = "Ukuran gambar maksimal 2 MB";
        } else {
            $info = getimagesize($file['tmp_name']);
            if ($info === false || ($info[2] != IMAGETYPE_JPEG && $info[2] != IMAGETYPE_PNG)) {
                $gambarError = "File yang dipilih bukan gambar jpg atau png yang valid";
            }
        }
    }

    if ($brandError == "" && $namaError == "" && $hargaError == "" && $stokError == "" && $deskripsiError == "" && $gambarError == "") {
        $gambar = "";
        if ($produkLama) {
            $gambar = $produkLama['productImage'];
        }

        if ($adaFile) {
            $gambar = "product_" . time() . rand(100, 999) . "." . $ekstensi;
            if (!move_uploaded_file($file['tmp_name'], "asset/product/" . $gambar)) {
                $gambarError = "Gagal menyimpan gambar ke folder asset/product";
            }
        }

        if ($gambarError == "") {
            $brandSql = (int)$brandID;
            $hargaSql = (int)$harga;
            $stokSql = (int)$stok;
            $namaAman = mysqli_real_escape_string($conn, $nama);
            $gambarAman = mysqli_real_escape_string($conn, $gambar);

            if ($deskripsi == "") {
                $deskripsiSql = "NULL";
            } else {
                $deskripsiSql = "'" . mysqli_real_escape_string($conn, $deskripsi) . "'";
            }

            if ($produkLama) {
                mysqli_query($conn, "UPDATE products SET brandID = $brandSql, productName = '$namaAman',
                                     productDescription = $deskripsiSql, productPrice = $hargaSql,
                                     productStock = $stokSql, productImage = '$gambarAman'
                                     WHERE productID = $id");
                $_SESSION['pesan_produk'] = "Produk berhasil diubah";
            } else {
                mysqli_query($conn, "INSERT INTO products (brandID, productName, productDescription, productPrice, productStock, productImage)
                                     VALUES ($brandSql, '$namaAman', $deskripsiSql, $hargaSql, $stokSql, '$gambarAman')");
                $_SESSION['pesan_produk'] = "Produk berhasil ditambahkan";
            }

            $_SESSION['jenis_produk'] = "sukses";
            header("Location: admin_products.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php if ($produkLama) { echo "Edit"; } else { echo "Add"; } ?> Product | L&amp;W</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin_product_form.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <section id="form-section">
        <div class="form-box-produk">
            <?php if ($produkLama) { ?>
                <h1>Edit Product</h1>
            <?php } else { ?>
                <h1>Add Product</h1>
            <?php } ?>

            <form method="POST" action="admin_product_form.php" enctype="multipart/form-data">
                <input type="hidden" name="productID" value="<?php echo $id; ?>">

                <label for="brandID">Brand</label>
                <select name="brandID" id="brandID">
                    <option value="">-- Pilih Brand --</option>
                    <?php foreach ($daftarBrand as $b) { ?>
                        <option value="<?php echo $b['brandID']; ?>" <?php if ($b['brandID'] == $brandID) { echo "selected"; } ?>><?php echo htmlspecialchars($b['brandName']); ?></option>
                    <?php } ?>
                </select>
                <?php if ($brandError != "") { ?>
                    <p class="error-msg"><?php echo $brandError; ?></p>
                <?php } ?>

                <label for="productName">Name</label>
                <input type="text" name="productName" id="productName" value="<?php echo htmlspecialchars($nama); ?>">
                <?php if ($namaError != "") { ?>
                    <p class="error-msg"><?php echo $namaError; ?></p>
                <?php } ?>

                <label for="productPrice">Price (Rp)</label>
                <input type="text" name="productPrice" id="productPrice" value="<?php echo htmlspecialchars($harga); ?>">
                <?php if ($hargaError != "") { ?>
                    <p class="error-msg"><?php echo $hargaError; ?></p>
                <?php } ?>

                <label for="productStock">Stock</label>
                <input type="text" name="productStock" id="productStock" value="<?php echo htmlspecialchars($stok); ?>">
                <?php if ($stokError != "") { ?>
                    <p class="error-msg"><?php echo $stokError; ?></p>
                <?php } ?>

                <label for="productDescription">Description (opsional)</label>
                <textarea name="productDescription" id="productDescription" rows="4"><?php echo htmlspecialchars($deskripsi); ?></textarea>
                <?php if ($deskripsiError != "") { ?>
                    <p class="error-msg"><?php echo $deskripsiError; ?></p>
                <?php } ?>

                <label for="productImage">Image (.jpg atau .png)</label>
                <?php if ($produkLama) { ?>
                    <div class="gambar-lama">
                        <img src="asset/product/<?php echo htmlspecialchars($produkLama['productImage']); ?>" alt="Gambar saat ini">
                        <span>Gambar saat ini. Pilih file baru hanya jika ingin menggantinya.</span>
                    </div>
                <?php } ?>
                <input type="file" name="productImage" id="productImage">
                <?php if ($gambarError != "") { ?>
                    <p class="error-msg"><?php echo $gambarError; ?></p>
                <?php } ?>

                <div class="tombol-baris">
                    <button type="submit">Save</button>
                    <a class="batal" href="admin_products.php">Cancel</a>
                </div>
            </form>
        </div>
    </section>

    <?php include "footer.php"; ?>
</body>
</html>