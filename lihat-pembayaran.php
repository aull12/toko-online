<?php
session_start();
//koneksi ke database
include 'koneksi.php';

$id_pembelian = $_GET['id'];

$ambil = $koneksi->query("SELECT * FROM pembayaran JOIN pembelian ON pembayaran.id_pembelian=pembelian.id_pembelian WHERE pembelian.id_pembelian='$id_pembelian'");
$detbay = $ambil->fetch_assoc();

// echo "<pre>";
// print_r($detbay);
// echo "</pre>";

// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";

// Jika belum ada pembayaran
if (empty($detbay)) {
  echo "<script>alert('Belum ada data pembayaran!');</script>";
  echo "<script>location='riwayat.php';</script>";
}

// Jika data pelanggan yang bayar tidak sesuai yang login
if ($_SESSION['pelanggan']['id_pelanggan'] != $detbay['id_pelanggan']) {
  echo "<script>alert('Akses ditolak!');</script>";
  echo "<script>location='riwayat.php';</script>";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lihat Pembayaran</title>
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
        <li>bukti pembayaran</li>
      </ul>
      <div class="card box">
        <div class="card-body">
          <h2>bukti Pembayaran</h2>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <div class="row ">

            <div class="col-md-8">
              <div class="card">
                <table class="table">
                  <tr>
                    <th>Nama</th>
                    <td>: <?= $detbay['nama']; ?></td>
                  </tr>
                  <tr>
                    <th>Bank</th>
                    <td>: <?= $detbay['bank']; ?></td>
                  </tr>
                  <tr>
                    <th>Tanggal</th>
                    <td>: <?= $detbay['tanggal']; ?></td>
                  </tr>
                  <tr>
                    <th>Jumlah</th>
                    <td>: Rp. <?= number_format($detbay['jumlah']); ?>,-</td>
                  </tr>
                </table>
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-body">
            <div class="col-md-6">
              <img src="bukti_pembayaran/<?= $detbay['bukti']; ?>" alt="" class="img-responsive w-75">
            </div>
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