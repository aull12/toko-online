<?php
session_start();

// Koneksi ke database
include 'koneksi.php';

// Mendapatkan id_produk dari url
$id_produk = $_GET['id'];

// Query ambil data
$ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
$detail = $ambil->fetch_assoc();

// echo "<pre>";
// print_r($detail);
// echo "</pre>";

// Jika tombol beli di klik
if (isset($_POST['beli'])) {
  // Mendapatkan jumlah yang diinputkan
  $jumlah = $_POST['jumlah'];

  // Masukkan ke keranjang belanja
  $_SESSION['keranjang'][$id_produk] = $jumlah;

  echo "<div class='alert alert-success'>Produk telah masuk ke keranjang</div>";
  echo "<meta http-equiv='refresh' content='1;url=keranjang.php'>";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Produk</title>
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Custom styles for this template-->
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

  <!-- Custom styles for this page -->
  <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

  <link rel="stylesheet" type="text/css" href="style.css">

</head>

<body>

  <!-- navbar -->
  <?php include 'templates/navbar.php'; ?>

  <section class="page-produk">
    <div class="container">
      <ul class="breadcrumb">
        <li><a href="index.php">beranda</a></li>
        <li>detail</li>
      </ul>
      <div class="card box">
        <div class="card-body">
          <h2>detail produk</h2>
        </div>
      </div>
      <div class="card">
        <div class="row rwn mt-5">


          <div class="col-md-6 crl">
            <div class="card">
              <img class=" h-75 w-100" src="foto_produk/<?= $detail['foto_produk']; ?>" class="img-responsive">
            </div>
          </div>


          <div class="col-md-6 mb-5">
            <h2><?= $detail['nama_produk']; ?></h2>
            <h4>Rp. <?= number_format($detail['harga_produk']); ?>,-</h4>
            <h5>Stok : <?= $detail['stok_produk']; ?></h5>
            <form action="" method="post">
              <div class="form-group">
                <div class="input-group">
                  <input type="number" min="1" max="<?= $detail['stok_produk']; ?>" class="form-control" name="jumlah">
                  <div class="input-group-btn">
                    <button class="btn btn-primary" name="beli">beli</button>
                  </div>
                </div>
              </div>
            </form>

            <div class="card ">
              <div class="card-body ">
                <h2>deskripsi produk</h2>
                <p><?= $detail['deskripsi_produk']; ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <?php include 'templates/footer.php'; ?>

  <script src="main.js"></script>
</body>

</html>