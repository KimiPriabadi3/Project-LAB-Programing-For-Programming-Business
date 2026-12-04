<?php
session_start();
include "config/koneksi.php";
include "cek_cookie.php";

if (isset($_SESSION['userRole']) && $_SESSION['userRole'] == "admin") {
    header("Location: admin_dashboard.php");
    exit;
}

$halaman = "home";

$banner = array(
    array("banner1.jpg", "catalog.php?brand=7"),
    array("banner2.jpg", "catalog.php?brand=9"),
    array("banner3.jpg", "catalog.php?brand=8"),
    array("banner4.jpg", "catalog.php?brand=1"),
    array("banner5.jpg", "catalog.php?brand=2")
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L&amp;W - Home</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div id="banner-area">
        <div id="dots">
            <?php for ($i = 0; $i < count($banner); $i++) { ?>
                <a class="dot" href="#banner<?php echo $i + 1; ?>"></a>
            <?php } ?>
        </div>

        <div id="banner-wrapper">
            <?php for ($i = 0; $i < count($banner); $i++) { ?>
                <a class="banner" id="banner<?php echo $i + 1; ?>" href="<?php echo $banner[$i][1]; ?>" style="background-image: url('asset/banner/<?php echo $banner[$i][0]; ?>');"></a>
            <?php } ?>
        </div>
    </div>

    <?php include "footer.php"; ?>

    <script src="home.js"></script>
</body>
</html>