<?php
session_start();
//koneksi ke database
include 'koneksi.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Wijaya Komputer Padang</title>
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Custom styles for this template-->
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

  <!-- Custom styles for this page -->
  <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

  <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

  <?php include 'templates/navbar.php'; ?>

  <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
      <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
      <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
      <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
    </ol>

    <div class="carousel-inner">

      <div class="carousel-item active c-item">
        <img class="d-block w-100 img-fluid c-img" src="assets/foto/banner11.jpeg" alt="First slide ">
        <div class="carousel-caption top-0 mt-5">
          <h5 class="display-1 font-weight-bold text-uppercase">Wijaya <span>komputer </span></h5>
          <p class="mb-5 fs-1 tex-capitalize" id="pon">menjual  produk leptop bekas yang anda butuhkan.</p>
          <a href="produk.php" class="btn btn-primary btn-lg px-4 py-2 fs-1 mb-3">beli sekarang</a>
        </div>

      </div>

      <div class="carousel-item c-item">
        <img class="d-block w-100 img-fluid c-img" src="assets/foto/banner5.jpeg" alt="Second slide">
        <div class="carousel-caption top-0 mt-5">
          <h5 class="display-1 font-weight-bold text-uppercase">Wijaya <span>komputer</span></h5>
          <p class="mb-5 fs-1 tex-capitalize" id="pon">menjual  produk leptop bekas yang anda butuhkan.</p>
          <a href="produk.php" class="btn btn-primary  btn-lg  px-4 py-2 fs-1 mb-3">beli sekarang</a>
        </div>

      </div>
      <div class="carousel-item c-item">
        <img class="d-block w-100 img-fluid c-img" src="assets/foto/banner12.jpeg" alt="Third slide">
        <div class="carousel-caption top-0 mt-5">
          <h5 class="display-1 font-weight-bold text-uppercase">Wijaya <span>komputer</span></h5>
          <p class="mb-5 fs-1 tex-capitalize" id="pon">menjual  produk leptop bekas yang anda butuhkan.</p>
          <a href="produk.php" class="btn btn-primary btn-lg px-4 py-2 fs-1 mb-3">beli sekarang</a>
        </div>
      </div>
    </div>
  </div>
 
 

  <div class="container-fluid ctrn" id="tentangkami">
    <section class="about">
      <h2 class="judul">TENTANG <span>KAMI</span></h2>
      <div class="row">
        <div class="col-md-6 about-img">
          <img src="assets/foto/banner6.jpg">
        </div>
        <div class="col-md-6 content">
          <h2>kenapa harus memilih produk kami?</h2>
          <p>"Jagalah Kualitas Produk Demi Kepuasan Pelanggan"
          </p>
          <p>Kami adalah perusahaan distributor laptop dan komputer yang berpusat di kota padang, kami melayani pembelian quantity mulai dari puluhan, ratusan, sampai ribuan unit
          </p>
          <p>"Sejarah Berdirinya Wijaya Komputer"
          </p>
          <p>Toko wijaya komputer merupakan bentuk perusahan yang bergerak dalam
bidang Elekteonik khususnya dalam bidang penjualan laptop secount. toko wijaya komputer ini beralamat di Jl. Sutan Syahrir No.127, Seberang Padang, Kec. Padang Sel., Kota Padang, Sumatera Barat 25214. berdiri di padang  pada bulan  januari tahun 2018 sampai pada saat sekarang, dan didirikan oleh saya sendiri (Haris Wijaya) ,toko ini juga memiliki karyawan sebanyak 4 orang.
          </p>
        </div>
      </div>
    </section>
  </div>





  <section class="produk" id="produk">
    <h2 class="judul">PRODUK <span>KAMI</span></h2>
    <div class="row">
      <?php
      $ambil = $koneksi->query("SELECT * FROM produk");
      while ($perproduk = $ambil->fetch_assoc()) :
      ?>
        <div class="col-md-3">
          <div class="card ">
            <img class="w-100" src="foto_produk/<?= $perproduk['foto_produk']; ?>">
            <div class="card-body content">
              <h5><?= $perproduk['nama_produk']; ?></h5>
              <p>Rp. <?= number_format($perproduk['harga_produk']); ?>,-</p>
              <a href="beli.php?id=<?= $perproduk['id_produk']; ?>" class="btn btn-outline-dark">
                <i class="fas fa-shopping-cart"></i> keranjang
              </a>
              <a href="detail.php?id=<?= $perproduk['id_produk']; ?>" class="btn btn-outline-dark">
                <i class="fas fa-eye"></i> detail
              </a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>

    </div>
  </section>
  <section class="kontak" id="ko">
    <h2 class="judul">KONTAK <span>KAMI</span></h2>
    <div class="row">

      <div class="col-md-6 kontak-map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.2620873826163!2d100.37296537428382!3d-0.9567411990340158!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4b9a17f4e3c47%3A0x3809699895c4230f!2sWijaya%20Komputer!5e0!3m2!1sid!2sid!4v1711969543957!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
      <div class="col-md-6 kontak-form">
        <form method="post">

          <div class="card">
            <div class="card-body">

              <div class="form-group row">
                <label class="col-sm-4 col-form-label">nama lengkap </label>:
                <div class="col-sm-7">
                  <input type="text" name="nama" class="form-control" placeholder="masukan nama" requered>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-sm-4 col-form-label">E-mail </label>:
                <div class="col-sm-7">
                  <input type="email" name="email" class="form-control" placeholder="masukan email" requered>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-sm-4 col-form-label">NO HP </label>:
                <div class="col-sm-7">
                  <input type="number" name="telephon" class="form-control" placeholder="masukan NO HP" requered>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-sm-4 col-form-label">pesan </label>:
                <div class="col-sm-7">
                  <textarea type="text" name="pesan" class="form-control" placeholder="masukan pesan" requered></textarea>
                </div>
              </div>
              <div class="text-center p-5 ">
                <button name="kirim" class="btn btn-dark">kirim</button>
              </div>
            </div>
          </div>
        </form>

      </div>
    </div>

  </section>

  <footer>
    <div class="container ctrn">
      <div class="row">
        <div class="col-4">
          <h4>Halaman Utama</h4>
          <ul class="footer-menu">
            <li><a href="index.php">beranda</a></li>
            <li><a href="tentang_kami.php">tentang kami</a></li>
            <li><a href="produk.php">produk</a></li>
            <li><a href="kontak.php">kontak</a></li>
          </ul>
        </div>

        <div class="col-4">
          <h4>hubungi kami</h4>
          <ul class="footer-kontak">
            <b><i class="fas-fa-store"></i>WIJAYA KOMPUTER</b>
            <br><b><i class="fas-fa-city"></i> SUMATRA BARAT</b>
            <br><b><i class="fas-fa-map-marker-alt"></i>PADANG</b>
            <br><b><i class="fas-fa-phone"></i> 082186845122</b>
            <br><b><i class="fas-fa-envelope"></i>Wijayawc99@gmail.com</b>
            <br><b><i class="fas-fa-user"></i>HARIS WIJAYA</b>
          </ul>
        </div>

        <div class="col-4">
          <h4>sosial media</h4>
          <ul class="footer-social">
            <a href="https://m.facebook.com/haris.siswoyo.9"><i class="fab fa-facebook"> facebook</i></a>
            <a href="https://www.instagram.com/wijaya.kom/?igsh=a2xtcWRpNG92Njhh"><i class="fab fa-instagram"></i> instagram</a>
            <a href="https://www.tiktok.com/@wijayakomputerpadang?_t=8l6dxnaLwUZ&_r=1"><i class="fab fa-tiktok"></i> tiktok</a>
            <a href="https://www.tokopedia.com/wijayakom99?utm_campaign=Shop-146521648-11197993-070224-contextual_image-semua_produk-LSfHao&utm_source=salinlink&utm_medium=share&fbclid=PAAaY_ys5CEXhnKufNjqzxGlkOSRxfYrkgtp8hgkyqQ5hO-ze_hWUO7HHRaNg&_branch_match_id=1290555391031964803&_branch_referrer=H4sIAAAAAAAAA8soKSkottLXL8nPzi9ITclM1MvJzMvWT00OSykzqzCNdE%2ByT0tKzslMsQ1wdEyMjK8sNnV2jcjI8y5N88sqrKpwz8n2Dw6qSIssyk4vKbDISM%2BuLAw0zfDXrUqNzwgP9Tf38AhK9EsHAE9XwcdnAAAA"><i class="fab fa-tokopedia"></i>tokopedia</a>
            <a href="https://wa.me/6282186845122/?text=hello">Cotact Me</a>
          </ul>
        </div>
      </div>
    </div>
    <div class="created">
      <p>created By <a href="#">AULIA RIFA_0255, FARHANA FITRI_0262</a>. | &copy; 2024</p>
    </div>
  </footer>






  <!-- Bootstrap core JavaScript-->
  <script src="assets/vendor/jquery/jquery.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="assets/js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="assets/js/demo/datatables-demo.js"></script>
  <script src="main.js"></script>


</body>

</html>