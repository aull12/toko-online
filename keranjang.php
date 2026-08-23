<?php
session_start();

//koneksi ke database
include 'koneksi.php';

if (empty($_SESSION["keranjang"]) or !isset($_SESSION["keranjang"])) {
  echo "<script>alert('Keranjang kosong, silahkan pilih produk!');</script>";
  echo "<script>location='index.php';</script>";
}

// echo "<pre>";
// print_r($_SESSION['keranjang']);
// echo "</pre>";
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Keranjang Belanja</title>
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Custom styles for this template-->
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

  <!-- Custom styles for this page -->
  <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

  <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

  <?php include 'templates/navbar.php'; ?>

  <section class="page-produk">
    <div class="container">
      <ul class="breadcrumb">
        <li><a href="index.php">beranda</a></li>
        <li>keranjang belanja</li>
      </ul>
      <div class="card box">
        <div class="card-body">
          <h2>keranjang belanja</h2>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subharga</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; ?>
              <?php foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) : ?>
                <!-- Menampilkan produk yang sedang duperulangkan berdasarkan id_produk -->
                <?php
                $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
                $pecah = $ambil->fetch_assoc();

                $subharga = $pecah['harga_produk'] * $jumlah;
                // echo "<pre>";
                // print_r($pecah);
                // echo "</pre>";
                ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $pecah['nama_produk']; ?></td>
                  <td>Rp. <?= number_format($pecah['harga_produk']); ?>,-</td>
                  <td><?= $jumlah; ?></td>
                  <td>Rp. <?= number_format($subharga); ?>,-</td>
                  <td>
                    <a href="hapuskeranjang.php?id=<?= $id_produk; ?>" class="btn btn-danger btn-xs">hapus</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

          <a href="produk.php" class="btn btn-outline-dark">Lanjutkan Belanja</a>
          <a href="checkout.php" class="btn btn-outline-primary">Checkout</a>
        </div>
      </div>
    </div>
  </section>



  <?php include 'templates/footer.php'; ?>

  <script src="main.js"></script>
</body>

</html>