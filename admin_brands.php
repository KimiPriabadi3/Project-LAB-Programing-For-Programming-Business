<?php
session_start();
include "config/koneksi.php";
include "cek_cookie.php";

if (!isset($_SESSION['userRole']) || $_SESSION['userRole'] != "admin") {
    header("Location: login.php");
    exit;
}

$halaman = "brands";

$pesan = "";
$jenisPesan = "";
if (isset($_SESSION['pesan_brand'])) {
    $pesan = $_SESSION['pesan_brand'];
    $jenisPesan = $_SESSION['jenis_brand'];
    unset($_SESSION['pesan_brand']);
    unset($_SESSION['jenis_brand']);
}

if (isset($_GET['hapus'])) {
    $hapusID = (int)$_GET['hapus'];

    $cek = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE brandID = $hapusID");
    $dipakai = mysqli_fetch_assoc($cek)['total'];

    if ($dipakai > 0) {
        $_SESSION['pesan_brand'] = "Brand tidak bisa dihapus karena masih dipakai oleh " . $dipakai . " produk";
        $_SESSION['jenis_brand'] = "error";
    } else {
        mysqli_query($conn, "DELETE FROM brands WHERE brandID = $hapusID");
        if (mysqli_affected_rows($conn) > 0) {
            $_SESSION['pesan_brand'] = "Brand berhasil dihapus";
            $_SESSION['jenis_brand'] = "sukses";
        } else {
            $_SESSION['pesan_brand'] = "Brand tidak ditemukan";
            $_SESSION['jenis_brand'] = "error";
        }
    }

    header("Location: admin_brands.php");
    exit;
}

$mode = "";
$editID = 0;
$nama = "";
$asal = "";
$namaError = "";
$asalError = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (isset($_POST['mode'])) {
        $mode = $_POST['mode'];
    }
    if (isset($_POST['brandID'])) {
        $editID = (int)$_POST['brandID'];
    }
    if (isset($_POST['brandName'])) {
        $nama = trim($_POST['brandName']);
    }
    if (isset($_POST['brandOrigin'])) {
        $asal = trim($_POST['brandOrigin']);
    }

    if ($mode == "tambah" || $mode == "edit") {
        if ($nama == "") {
            $namaError = "Brand Name wajib diisi";
        } else if (strlen($nama) > 30) {
            $namaError = "Brand Name maksimal 30 karakter";
        }

        if ($asal == "") {
            $asalError = "Brand Origin wajib diisi";
        } else if (strlen($asal) > 100) {
            $asalError = "Brand Origin maksimal 100 karakter";
        }

        if ($namaError == "" && $asalError == "") {
            $namaAman = mysqli_real_escape_string($conn, $nama);
            $asalAman = mysqli_real_escape_string($conn, $asal);

            if ($mode == "tambah") {
                mysqli_query($conn, "INSERT INTO brands (brandName, brandOrigin) VALUES ('$namaAman', '$asalAman')");
                $_SESSION['pesan_brand'] = "Brand berhasil ditambahkan";
                $_SESSION['jenis_brand'] = "sukses";
            } else {
                mysqli_query($conn, "UPDATE brands SET brandName = '$namaAman', brandOrigin = '$asalAman' WHERE brandID = $editID");
                $_SESSION['pesan_brand'] = "Brand berhasil diubah";
                $_SESSION['jenis_brand'] = "sukses";
            }

            header("Location: admin_brands.php");
            exit;
        }
    } else {
        $mode = "";
    }
} else {
    if (isset($_GET['tambah'])) {
        $mode = "tambah";
    } else if (isset($_GET['edit'])) {
        $editID = (int)$_GET['edit'];
        $hasilEdit = mysqli_query($conn, "SELECT * FROM brands WHERE brandID = $editID");
        $brandEdit = mysqli_fetch_assoc($hasilEdit);

        if ($brandEdit) {
            $mode = "edit";
            $nama = $brandEdit['brandName'];
            $asal = $brandEdit['brandOrigin'];
        } else {
            $pesan = "Brand tidak ditemukan";
            $jenisPesan = "error";
        }
    }
}

$hasil = mysqli_query($conn, "SELECT * FROM brands ORDER BY brandID");
$daftarBrand = array();
while ($row = mysqli_fetch_assoc($hasil)) {
    $daftarBrand[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Brand | L&amp;W</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin_brands.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <section id="brand-section">
        <div id="brand-atas">
            <h1>Manage Brand</h1>
            <a class="tombol" href="admin_brands.php?tambah=1">Add Brand</a>
        </div>

        <?php if ($pesan != "") { ?>
            <p class="pesan <?php echo $jenisPesan; ?>"><?php echo htmlspecialchars($pesan); ?></p>
        <?php } ?>

        <div id="brand-box">
            <table>
                <thead>
                    <tr>
                        <th>Brand ID</th>
                        <th>Brand Name</th>
                        <th>Origin</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($daftarBrand) == 0) { ?>
                        <tr>
                            <td colspan="4" class="kosong">Belum ada brand.</td>
                        </tr>
                    <?php } ?>

                    <?php foreach ($daftarBrand as $b) { ?>
                        <tr>
                            <td><?php echo $b['brandID']; ?></td>
                            <td><?php echo htmlspecialchars($b['brandName']); ?></td>
                            <td><?php echo htmlspecialchars($b['brandOrigin']); ?></td>
                            <td>
                                <a class="edit" href="admin_brands.php?edit=<?php echo $b['brandID']; ?>">Edit</a>
                                <a class="hapus" href="admin_brands.php?hapus=<?php echo $b['brandID']; ?>" onclick="return confirm('Hapus brand ini?')">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php if ($mode == "tambah" || $mode == "edit") { ?>
        <div id="overlay">
            <div id="popup">
                <a class="tutup" href="admin_brands.php">&times;</a>

                <?php if ($mode == "tambah") { ?>
                    <h2>Add Brand</h2>
                <?php } else { ?>
                    <h2>Edit Brand</h2>
                <?php } ?>

                <form method="POST" action="admin_brands.php">
                    <input type="hidden" name="mode" value="<?php echo $mode; ?>">
                    <input type="hidden" name="brandID" value="<?php echo $editID; ?>">

                    <label for="brandName">Brand Name</label>
                    <input type="text" name="brandName" id="brandName" value="<?php echo htmlspecialchars($nama); ?>">
                    <?php if ($namaError != "") { ?>
                        <p class="error-msg"><?php echo $namaError; ?></p>
                    <?php } ?>

                    <label for="brandOrigin">Brand Origin</label>
                    <input type="text" name="brandOrigin" id="brandOrigin" value="<?php echo htmlspecialchars($asal); ?>">
                    <?php if ($asalError != "") { ?>
                        <p class="error-msg"><?php echo $asalError; ?></p>
                    <?php } ?>

                    <button type="submit">Save</button>
                </form>
            </div>
        </div>
    <?php } ?>

    <?php include "footer.php"; ?>
</body>
</html>